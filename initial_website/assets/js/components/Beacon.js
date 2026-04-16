const { useState, useEffect, useRef } = React;

// Utility to get cookies for session continuity
const getCookie = (name) => {
    let nameEQ = name + "=";
    let ca = document.cookie.split(';');
    for (let i = 0; i < ca.length; i++) {
        let c = ca[i];
        while (c.charAt(0) == ' ') c = c.substring(1, c.length);
        if (c.indexOf(nameEQ) == 0) return JSON.parse(c.substring(nameEQ.length, c.length));
    }
    return null;
};

// Compact components for rich data rendering
const HotelCard = ({ hotel }) => (
    <div className="min-w-[220px] bg-white border border-indigo/10 rounded-premium overflow-hidden shadow-sm flex flex-col shrink-0">
        <div className="relative h-24 overflow-hidden">
            <img src={hotel.hotel_image} alt={hotel.hotel_name} className="w-full h-full object-cover" />
            <div className="absolute inset-0 bg-gradient-to-t from-midnight/60 to-transparent"></div>
        </div>
        <div className="p-4 flex flex-col flex-grow bg-white">
            <h5 className="text-midnight font-black text-[10px] uppercase tracking-wider mb-1 truncate">{hotel.hotel_name}</h5>
            <p className="text-midnight/40 text-[7px] uppercase tracking-widest mb-3 line-clamp-1">{hotel.hotel_address}</p>
            <a href={hotel.hotel_website} target="_blank" className="mt-auto px-4 py-2 bg-grad-evenza text-white text-[7px] font-black uppercase tracking-widest rounded-premium text-center shadow-violet hover:scale-105 transition-all">
                Book Now
            </a>
        </div>
    </div>
);

const SpeakerCard = ({ speaker }) => (
    <div className="min-w-[180px] bg-midnight border border-white/10 rounded-premium p-4 shadow-evenza flex flex-col items-center text-center shrink-0">
        <div className="w-16 h-16 rounded-full border border-indigo/30 p-1 mb-3">
            <img src={speaker.image_path} alt={speaker.name} className="w-full h-full object-cover rounded-full" />
        </div>
        <h5 className="text-white font-black text-[9px] uppercase tracking-widest mb-1 truncate w-full">{speaker.name}</h5>
        <p className="text-indigo text-[7px] font-black uppercase mb-2 tracking-tighter truncate w-full">{speaker.title}</p>
        <div className="mt-2 pt-2 border-t border-white/5 w-full">
            <span className="text-[6px] font-black uppercase tracking-widest text-white/30">Kingdom General</span>
        </div>
    </div>
);

const Beacon = () => {
    const [isOpen, setIsOpen] = useState(false);
    const [messages, setMessages] = useState([]);
    const [inputValue, setInputValue] = useState("");
    const [isThinking, setIsThinking] = useState(false);
    const [unreadCount, setUnreadCount] = useState(0);
    const [usageCount, setUsageCount] = useState(0);
    const [userMeta, setUserMeta] = useState({ name: 'Guest', gender: 'other' });
    const dailyLimit = 10;
    const messagesEndRef = useRef(null);
    const abortControllerRef = useRef(null);

    // Sync with existing session and usage quota
    useEffect(() => {
        // 1. Sync Guest Identity
        const savedMeta = getCookie('ifc_guest_meta');
        if (savedMeta) setUserMeta(savedMeta);

        // 2. Sync Usage Quota
        const usageData = getCookie('ifc_chat_usage') || { count: 0, date: new Date().toDateString() };
        if (usageData.date !== new Date().toDateString()) {
            setUsageCount(0); // Reset for new day
        } else {
            setUsageCount(usageData.count);
        }

        // 3. Initial Greeting
        const greeting = `Welcome, Visionary${savedMeta ? ' **' + savedMeta.name + '**' : ''}. I am the **IFC 2026 Assistant**. How can I assist you in navigating the divine mandate of IFC 2026 today?`;
        setMessages([{ text: greeting, type: "bot", hotels: [], speakers: [] }]);
        setUnreadCount(1);
    }, []);

    const scrollToBottom = () => {
        messagesEndRef.current?.scrollIntoView({ behavior: "smooth" });
    };

    useEffect(() => {
        scrollToBottom();
        if (isOpen) setUnreadCount(0);
    }, [messages, isOpen]);

    const handleSend = async (textOverride = null) => {
        const text = textOverride || inputValue.trim();
        if (!text) return;

        // Check Hard Quota
        if (usageCount >= dailyLimit) {
            setMessages(prev => [...prev, { 
                text: "You have reached your daily quota of **10 prompts**. To maintain premium performance for all guests, please return tomorrow or visit the Command Centre office.", 
                type: 'bot', 
                hotels: [], 
                speakers: [] 
            }]);
            return;
        }

        // Add User Message
        setMessages(prev => [...prev, { text, type: "user", hotels: [], speakers: [] }]);
        setInputValue("");
        setIsThinking(true);

        // Increment & Persist Quota
        const newCount = usageCount + 1;
        setUsageCount(newCount);
        const d = new Date();
        d.setTime(d.getTime() + (24 * 60 * 60 * 1000));
        document.cookie = `ifc_chat_usage=${JSON.stringify({ count: newCount, date: new Date().toDateString() })};expires=${d.toUTCString()};path=/`;

        try {
            abortControllerRef.current = new AbortController();
            const response = await fetch('ai-handler.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message: text, userMeta }),
                signal: abortControllerRef.current.signal
            });

            setIsThinking(false);
            const reader = response.body.getReader();
            const decoder = new TextDecoder();
            let isFirstChunk = true;
            let buffer = '';

            while (true) {
                const { value, done } = await reader.read();
                if (done) break;

                buffer += decoder.decode(value, { stream: true });
                const lines = buffer.split('\n');
                buffer = lines.pop();

                lines.forEach(line => {
                    const trimmedLine = line.trim();
                    if (trimmedLine.startsWith('data: ')) {
                        try {
                            const data = JSON.parse(trimmedLine.substring(6));
                            
                            if (isFirstChunk) {
                                setMessages(prev => [...prev, { text: '', type: 'bot', isStreaming: true, hotels: [], speakers: [] }]);
                                isFirstChunk = false;
                            }

                            if (data.text) {
                                setMessages(prev => {
                                    const newMsgs = [...prev];
                                    const lastMsg = newMsgs[newMsgs.length - 1];
                                    if (lastMsg && lastMsg.type === 'bot') {
                                        lastMsg.text += data.text;
                                    }
                                    return newMsgs;
                                });
                            }

                            if (data.status === 'done') {
                                setMessages(prev => {
                                    const newMsgs = [...prev];
                                    const lastMsg = newMsgs[newMsgs.length - 1];
                                    if (lastMsg && lastMsg.type === 'bot') {
                                        lastMsg.isStreaming = false;
                                        lastMsg.hotels = data.hotels || [];
                                        lastMsg.speakers = data.speakers || [];
                                    }
                                    return newMsgs;
                                });
                                if (!isOpen) setUnreadCount(prev => prev + 1);
                            }

                            if (data.error) {
                                setMessages(prev => [...prev, { text: "Error: " + data.error, type: 'bot', hotels: [], speakers: [] }]);
                            }
                        } catch (e) {
                            // Skip malformed chunks
                        }
                    }
                });
            }
        } catch (error) {
            if (error.name !== 'AbortError') {
                setIsThinking(false);
                setMessages(prev => [...prev, { text: "Protocol disruption. Please check your network connection.", type: 'bot', hotels: [], speakers: [] }]);
            }
        } finally {
            abortControllerRef.current = null;
        }
    };

    const handleStop = () => {
        if (abortControllerRef.current) {
            abortControllerRef.current.abort();
            setIsThinking(false);
            setMessages(prev => {
                const newMsgs = [...prev];
                const lastMsg = newMsgs[newMsgs.length - 1];
                if (lastMsg && lastMsg.type === 'bot' && lastMsg.isStreaming) {
                    lastMsg.isStreaming = false;
                }
                return newMsgs;
            });
        }
    };

    const suggestions = ["Theme 2026", "Speaker Lineup", "Hotel Partners"];

    return (
        <div className="fixed bottom-8 right-8 z-[2000] font-heading">
            {/* Circular Chat Toggle Icon */}
            {!isOpen && (
                <div 
                    onClick={() => setIsOpen(true)}
                    className="relative w-16 h-16 bg-grad-evenza rounded-full flex items-center justify-center text-white shadow-violet cursor-pointer transition-all hover:scale-110 active:scale-95 group animate-float border border-white/10"
                >
                    <i className="fas fa-comment-dots text-xl group-hover:rotate-12 transition-transform"></i>
                    <div className="absolute inset-0 rounded-full border-2 border-indigo animate-ping opacity-20"></div>

                    {unreadCount > 0 && (
                        <div className="absolute -top-1 -right-1 w-6 h-6 bg-red-500 text-white text-[10px] font-black rounded-full flex items-center justify-center border-2 border-white shadow-sm scale-in-center">
                            {unreadCount}
                        </div>
                    )}
                </div>
            )}

            {/* AI Drawer Interface */}
            <div className={`absolute bottom-0 right-0 w-[420px] max-w-[95vw] h-[640px] max-h-[85vh] bg-white/95 rounded-premium shadow-evenza flex flex-col transition-all duration-700 ease-[cubic-bezier(0.23,1,0.32,1)] border border-indigo/10 overflow-hidden backdrop-blur-3xl ${isOpen ? 'translate-y-0 opacity-100' : 'translate-y-[120%] opacity-0 pointer-events-none'}`}>
                {/* Header */}
                <div className="p-8 bg-midnight text-white flex justify-between items-center relative overflow-hidden">
                    <div className="absolute inset-0 bg-indigo/10 opacity-30"></div>
                    <div className="flex items-center gap-4 relative z-10">
                        <div className="w-10 h-10 bg-white/10 rounded-premium flex items-center justify-center border border-white/20 p-2">
                            <img src="assets/images/logo/logo-light.png" alt="Logo" className="w-full h-auto" />
                        </div>
                        <div>
                            <h4 className="font-heading font-black text-xs tracking-[0.2em] leading-none text-white uppercase italic">IFC 2026</h4>
                            <p className="font-mono text-[8px] text-white/40 uppercase tracking-[0.2em] mt-2 font-bold">Global Mandate Assistant</p>
                        </div>
                    </div>
                    <button onClick={() => setIsOpen(false)} className="text-white/30 hover:text-white transition-colors relative z-10 px-2">
                        <i className="fas fa-circle-xmark text-xl"></i>
                    </button>
                </div>

                {/* Messages Hub */}
                <div className="flex-1 p-8 overflow-y-auto space-y-8 font-body text-xs bg-section/20 custom-scrollbar scroll-smooth">
                    {messages.map((msg, idx) => (
                        <div key={idx} className={`flex flex-col ${msg.type === 'user' ? 'items-end' : 'items-start'}`}>
                            <div className={`max-w-[85%] p-6 rounded-premium leading-relaxed animate-fade-in border shadow-sm ${msg.type === 'bot' ? 'bg-white text-midnight/70 border-indigo/5 rounded-bl-none self-start font-light italic' : 'bg-midnight text-white border-white/10 rounded-br-none self-end font-black shadow-evenza'}`}>
                                <p dangerouslySetInnerHTML={{ __html: msg.text.replace(/\*\*(.*?)\*\*/g, '<strong class="text-indigo font-black">$1</strong>') }}></p>
                                {msg.isStreaming && (
                                    <span className="inline-flex gap-1 ml-2 align-middle">
                                        <span className="w-1 h-1 bg-indigo/40 rounded-full animate-bounce [animation-delay:-0.3s]"></span>
                                        <span className="w-1 h-1 bg-indigo/40 rounded-full animate-bounce [animation-delay:-0.15s]"></span>
                                        <span className="w-1 h-1 bg-indigo/40 rounded-full animate-bounce"></span>
                                    </span>
                                )}
                            </div>

                            {/* Thinking State */}
                            {msg.type === 'user' && idx === messages.length - 1 && isThinking && (
                                <div className="flex items-center gap-3 mt-4 self-start animate-fade-in">
                                    <div className="w-1.5 h-1.5 bg-indigo rounded-full animate-ping"></div>
                                    <span className="text-midnight/30 text-[8px] uppercase font-black tracking-widest italic">Analyzing conference protocols...</span>
                                </div>
                            )}

                            {/* Contextual Rich Data */}
                            {msg.hotels && msg.hotels.length > 0 && (
                                <div className="mt-6 w-full overflow-x-auto pb-4 custom-scrollbar flex gap-4 animate-fade-in">
                                    {msg.hotels.map((h, i) => <HotelCard key={i} hotel={h} />)}
                                </div>
                            )}
                            {msg.speakers && msg.speakers.length > 0 && (
                                <div className="mt-6 w-full overflow-x-auto pb-4 custom-scrollbar flex gap-4 animate-fade-in">
                                    {msg.speakers.map((s, i) => <SpeakerCard key={i} speaker={s} />)}
                                </div>
                            )}
                        </div>
                    ))}
                    <div ref={messagesEndRef} />
                </div>

                {/* Suggestions - Always visible after responses unless quota is met */}
                {usageCount < dailyLimit && !isThinking && !messages.some(m => m.isStreaming) && (
                    <div className="px-8 py-5 flex gap-3 flex-wrap bg-white/50 border-t border-indigo/5 animate-fade-in">
                        {suggestions.map((s, idx) => (
                            <button 
                                key={idx} 
                                onClick={() => handleSend(s)}
                                className="px-5 py-2.5 rounded-premium border border-indigo/10 text-[8px] font-black text-indigo/60 hover:border-indigo hover:text-indigo transition-all uppercase tracking-[0.3em] bg-white shadow-sm"
                            >
                                {s}
                            </button>
                        ))}
                    </div>
                )}

                {/* Command Input Area */}
                <div className="p-8 border-t border-indigo/5 bg-white flex gap-4 items-center relative">
                    {/* Quota Progress Bar */}
                    <div className="absolute top-0 left-0 h-[2px] bg-indigo transition-all duration-500" style={{ width: `${(usageCount / dailyLimit) * 100}%` }}></div>

                    <input 
                        type="text" 
                        value={inputValue}
                        onChange={(e) => setInputValue(e.target.value)}
                        onKeyPress={(e) => e.key === 'Enter' && handleSend()}
                        disabled={isThinking || messages.some(m => m.isStreaming) || usageCount >= dailyLimit}
                        className="flex-1 h-14 px-8 rounded-premium border border-indigo/10 bg-section text-midnight focus:bg-white focus:border-indigo outline-none text-xs transition-all placeholder:text-midnight/30 tracking-tight"
                        placeholder={usageCount >= dailyLimit ? "Daily quota reached (10/10)" : "Establish command query..."} 
                    />
                    
                    {(isThinking || messages.some(m => m.isStreaming)) ? (
                        <button 
                            onClick={handleStop}
                            className="w-14 h-14 bg-red-500 text-white rounded-premium flex items-center justify-center hover:scale-105 transition-all shadow-lg active:scale-90 flex-shrink-0 animate-pulse"
                        >
                            <i className="fas fa-stop text-[10px]"></i>
                        </button>
                    ) : (
                        <button 
                            onClick={() => handleSend()}
                            disabled={usageCount >= dailyLimit}
                            className={`w-14 h-14 rounded-premium flex items-center justify-center transition-all shadow-violet active:scale-90 flex-shrink-0 ${usageCount >= dailyLimit ? 'bg-midnight/20 text-white/20' : 'bg-grad-evenza text-white hover:scale-105'}`}
                        >
                            <i className="fas fa-paper-plane text-[10px]"></i>
                        </button>
                    )}
                </div>
            </div>
        </div>
    );
};

const rootElement = document.getElementById('beacon-root');
if (rootElement) {
    const root = ReactDOM.createRoot(rootElement);
    root.render(<Beacon />);
}
