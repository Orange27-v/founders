<?php include "includes/header.php"; ?>

<!-- Immersive Enquiry Hub: Midnight Aesthetic -->
<section class="relative bg-midnight min-h-screen flex flex-col font-body antialiased transition-colors duration-700">
    <!-- Immersive Background Layers -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
        <div class="absolute top-[10%] left-[15%] w-[600px] h-[600px] bg-indigo/10 rounded-full blur-[160px] animate-pulse-slow"></div>
        <div class="absolute bottom-[10%] right-[15%] w-[500px] h-[500px] bg-violet/5 rounded-full blur-[140px]"></div>
    </div>

    <!-- App Root for React: Flex Anchored for Visibility -->
    <div id="ai-chat-root" class="flex-grow flex flex-col h-full w-full overflow-hidden relative z-10 transition-all duration-700">
        <!-- Initial Loading State (Replaced by React) -->
        <div class="flex-grow flex flex-col items-center justify-center space-y-8 animate-fade-in">
            <div class="relative w-24 h-24">
                <div class="absolute inset-0 border-4 border-white/5 rounded-full"></div>
                <div class="absolute inset-0 border-4 border-indigo rounded-full border-t-transparent animate-spin"></div>
                <div class="absolute inset-4 bg-white/10 backdrop-blur-3xl rounded-full flex items-center justify-center">
                    <i class="fas fa-sparkles text-indigo text-xl animate-pulse"></i>
                </div>
            </div>
            <div class="text-center space-y-2">
                <h3 class="text-white font-black uppercase tracking-[0.4em] text-xs">Initializing IFC Assistant</h3>
                <p class="text-white/20 text-[9px] uppercase tracking-widest animate-pulse">Establishing Connection...</p>
            </div>
        </div>
    </div>
</section>

<!-- React, ReactDOM, and Babel CDN -->
<script src="https://unpkg.com/react@18/umd/react.production.min.js" crossorigin></script>
<script src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js" crossorigin></script>
<script src="https://unpkg.com/babel-standalone@6/babel.min.js"></script>

<!-- Immersive Styles: Light Mode Overrides -->
<style>
    body { background: #001B2E; }
    .custom-scrollbar::-webkit-scrollbar { width: 0px; }
    .scroll-hide::-webkit-scrollbar { display: none; }
    .scroll-hide { -ms-overflow-style: none; scrollbar-width: none; }
    
    @keyframes fade-up {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-up { animation: fade-up 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    
    @keyframes fade-in {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    .animate-fade-in { animation: fade-in 0.6s ease-out forwards; }

    @keyframes pulse-thinking {
        0%, 100% { opacity: 0.3; transform: scale(0.9); }
        50% { opacity: 1; transform: scale(1.1); }
    }
    .thinking-dot { animation: pulse-thinking 1.2s infinite; }

    /* Preloader Animation */
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .animate-spin { animation: spin 1s linear infinite; }
</style>

<script type="text/babel">
    const { useState, useEffect, useRef } = React;

    // Cookie Utilities
    const setCookie = (name, value, hours) => {
        const d = new Date();
        d.setTime(d.getTime() + (hours * 60 * 60 * 1000));
        let expires = "expires=" + d.toUTCString();
        document.cookie = name + "=" + JSON.stringify(value) + ";" + expires + ";path=/";
    };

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

    const HotelCard = ({ hotel }) => (
        <div className="min-w-[280px] md:min-w-[320px] bg-white/5 backdrop-blur-3xl border border-white/10 rounded-lg overflow-hidden shadow-2xl flex flex-col group transition-all hover:bg-white/11">
        <div className="relative h-44 overflow-hidden">
            <img src={hotel.hotel_image} alt={hotel.hotel_name} className="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" />
            <div className="absolute inset-0 bg-gradient-to-t from-midnight/80 to-transparent"></div>
        </div>
            <div className="p-6 flex flex-col flex-grow">
                <h3 className="text-white font-black text-lg mb-2 leading-tight uppercase tracking-wider">{hotel.hotel_name}</h3>
                <p className="text-white/40 text-[10px] uppercase tracking-widest mb-4 flex items-center gap-2">
                    <i className="fas fa-map-marker-alt text-indigo"></i> {hotel.hotel_address}
                </p>
                <div className="mt-auto pt-4 flex items-center justify-between border-t border-white/5">
                    <span className="text-indigo font-black text-[10px] uppercase tracking-tighter">Official Hotel Partner</span>
                    <a href={hotel.hotel_website} target="_blank" className="px-5 py-2.5 bg-white text-midnight text-[9px] font-black uppercase tracking-widest rounded-lg hover:bg-indigo hover:text-midnight transition-all transform active:scale-95 shadow-xl">
                        Book Now
                    </a>
                </div>
            </div>
        </div>
    );

    const SpeakerCard = ({ speaker }) => (
        <div className="min-w-[240px] md:min-w-[260px] bg-white/5 backdrop-blur-3xl border border-white/10 rounded-lg p-6 shadow-2xl flex flex-col items-center text-center group transition-all hover:bg-white/11 animate-fade-up">
            <div className="w-24 h-24 md:w-32 md:h-32 rounded-full border-2 border-indigo p-1 mb-6 group-hover:scale-105 transition-transform duration-500 relative">
                <div className="absolute inset-0 rounded-full border border-white/20 animate-pulse"></div>
                <img src={speaker.image_path} alt={speaker.name} className="w-full h-full object-cover rounded-full shadow-2xl" />
            </div>
            <h3 className="text-white font-black text-sm uppercase tracking-widest mb-1">{speaker.name}</h3>
            <p className="text-indigo text-[9px] font-black uppercase mb-4 tracking-tighter">{speaker.title}</p>
            <p className="text-white/50 text-[10px] font-light leading-relaxed line-clamp-2 italic">
                "{speaker.description}"
            </p>
            <div className="mt-6 pt-4 border-t border-white/5 w-full">
                <span className="text-[8px] font-black uppercase tracking-[0.3em] text-white/30 group-hover:text-indigo transition-colors duration-300">
                   Kingdom General
                </span>
            </div>
        </div>
    );

    const AiChatApp = () => {
        const [messages, setMessages] = useState([]);
        const [inputValue, setInputValue] = useState('');
        const [isThinking, setIsThinking] = useState(false);
        const [thinkingText, setThinkingText] = useState('Consulting Knowledge Base...');
        const [guestAvatar, setGuestAvatar] = useState('');
        const [userMeta, setUserMeta] = useState(null);
        const [onboardingData, setOnboardingData] = useState({ name: '', gender: '' });
        const [usageCount, setUsageCount] = useState(0);
        const dailyLimit = 10;
        const messagesEndRef = useRef(null);
        const abortControllerRef = useRef(null);

        // Initialize session
        useEffect(() => {
            const savedMeta = getCookie('ifc_guest_meta');
            if (savedMeta) {
                setUserMeta(savedMeta);
                initializeChat(savedMeta);
            }

            // Sync usage quota
            const usageData = getCookie('ifc_chat_usage') || { count: 0, date: new Date().toDateString() };
            if (usageData.date !== new Date().toDateString()) {
                setUsageCount(0);
                setCookie('ifc_chat_usage', { count: 0, date: new Date().toDateString() }, 24);
            } else {
                setUsageCount(usageData.count);
            }
        }, []);

        const initializeChat = (meta) => {
            // Assign gender-aware avatar
            const maleAvatars = ['guest_1.png', 'guest_2.png'];
            const femaleAvatars = ['guest_3.png', 'guest_4.png'];
            const bank = meta.gender === 'male' ? maleAvatars : femaleAvatars;
            setGuestAvatar(bank[Math.floor(Math.random() * bank.length)]);

            setMessages([
                { 
                    role: 'ai', 
                    text: `Welcome, **${meta.name}**, to the International Founder Conference 2026 Assistant. \n\n I am here to assist with any questions regarding the conference, registration, or logistics. \n\n How can we facilitate your journey to Master's City today?`, 
                    isStreaming: false, 
                    hotels: [],
                    speakers: []
                }
            ]);
        };

        const handleOnboardingSubmit = (e) => {
            e.preventDefault();
            if (!onboardingData.name || !onboardingData.gender) return;
            
            setCookie('ifc_guest_meta', onboardingData, 24);
            setUserMeta(onboardingData);
            initializeChat(onboardingData);
        };

        const thinkingMessages = [
            "Consulting Knowledge Base...",
            "Searching Speaker Schedules...",
            "Retrieving Accommodation Options...",
            "Analyzing Registration Protocols...",
            "Coordinating Event Logistics...",
            "Synchronizing Real-time Data...",
            "Processing Briefing Notes...",
            "Finalizing Detailed Insights..."
        ];

        useEffect(() => {
            let interval;
            if (isThinking) {
                let idx = 0;
                interval = setInterval(() => {
                    idx = (idx + 1) % thinkingMessages.length;
                    setThinkingText(thinkingMessages[idx]);
                }, 1500);
            }
            return () => clearInterval(interval);
        }, [isThinking]);

        const scrollToBottom = () => {
            messagesEndRef.current?.scrollIntoView({ behavior: "smooth" });
        };

        useEffect(() => {
            scrollToBottom();
        }, [messages, isThinking]);

        const handleSend = async (textOverride = null) => {
            const text = textOverride || inputValue.trim();
            if (!text) return;

            // Check Daily Limit
            if (usageCount >= dailyLimit) {
                setMessages(prev => [...prev, { 
                    role: 'ai', 
                    text: "You have reached your daily quota of **10 prompts**. To maintain premium performance for all guests, we limit daily usage. Please return tomorrow or consult a founder for extended access.", 
                    isStreaming: false, 
                    hotels: [],
                    speakers: []
                }]);
                return;
            }

            // Add User Message
            setMessages(prev => [...prev, { role: 'user', text, isStreaming: false, hotels: [], speakers: [] }]);
            setInputValue('');
            setIsThinking(true);

            // Increment Usage
            const newCount = usageCount + 1;
            setUsageCount(newCount);
            setCookie('ifc_chat_usage', { count: newCount, date: new Date().toDateString() }, 24);

            try {
                abortControllerRef.current = new AbortController();
                const response = await fetch('ai-handler.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ 
                        message: text,
                        userMeta: userMeta // Pass guest identity for personalization
                    }),
                    signal: abortControllerRef.current.signal
                });

                setIsThinking(false);
                const reader = response.body.getReader();
                const decoder = new TextDecoder();
                let isFirstChunk = true;
                let currentAiMsgIndex = -1;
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
                                    setMessages(prev => [...prev, { role: 'ai', text: '', isStreaming: true, hotels: [], speakers: [] }]);
                                    isFirstChunk = false;
                                }

                                if (data.text) {
                                    setMessages(prev => {
                                        const newMsgs = [...prev];
                                        const lastMsg = newMsgs[newMsgs.length - 1];
                                        if (lastMsg && lastMsg.role === 'ai') {
                                            lastMsg.text += data.text;
                                        }
                                        return newMsgs;
                                    });
                                }

                                if (data.status === 'done') {
                                    setMessages(prev => {
                                        const newMsgs = [...prev];
                                        const lastMsg = newMsgs[newMsgs.length - 1];
                                        if (lastMsg && lastMsg.role === 'ai') {
                                            lastMsg.isStreaming = false;
                                            lastMsg.hotels = data.hotels || [];
                                            lastMsg.speakers = data.speakers || [];
                                        }
                                        return newMsgs;
                                    });
                                }

                                if (data.error) {
                                    setMessages(prev => [...prev, { role: 'ai', text: "Error: " + data.error, isStreaming: false, hotels: [], speakers: [] }]);
                                }
                            } catch (e) {
                                // Silent skip for malformed chunks (though now much rarer)
                            }
                        }
                    });
                }
            } catch (error) {
                if (error.name === 'AbortError') {
                    console.log('Fetch aborted');
                } else {
                    setIsThinking(false);
                    setMessages(prev => [...prev, { role: 'ai', text: "Connection error. Please check your network.", isStreaming: false, hotels: [], speakers: [] }]);
                }
            } finally {
                abortControllerRef.current = null;
            }
        };

        const handleStop = () => {
            if (abortControllerRef.current) {
                abortControllerRef.current.abort();
                abortControllerRef.current = null;
                setIsThinking(false);
                setMessages(prev => {
                    const newMsgs = [...prev];
                    const lastMsg = newMsgs[newMsgs.length - 1];
                    if (lastMsg && lastMsg.role === 'ai' && lastMsg.isStreaming) {
                        lastMsg.isStreaming = false;
                    }
                    return newMsgs;
                });
            }
        };

        const prompts = [
            { label: 'Hotel Booking', icon: 'hotel' },
            { label: 'Kingdom Generals', icon: 'users-crown' },
            { label: 'Conference Schedule', icon: 'calendar-clock' },
            { label: 'The Territorial Vision', icon: 'sparkles' },
            { label: 'Childcare & Nursing', icon: 'baby-carriage' },
            { label: 'Free Transportation', icon: 'bus-front' }
        ];

        if (!userMeta) {
            return (
                <div className="flex-grow flex flex-col items-center justify-center relative z-10 w-full px-6 pt-32 pb-20">
                    <div className="w-full max-w-md bg-white/5 backdrop-blur-3xl border border-white/10 rounded-lg p-10 md:p-12 shadow-2xl animate-fade-up">
                        <div className="text-center mb-10">
                            <div className="w-16 h-16 bg-indigo/20 rounded-lg flex items-center justify-center text-indigo mx-auto mb-6">
                                <i className="fas fa-id-card text-2xl"></i>
                            </div>
                            <h2 className="text-white text-2xl font-heading font-black tracking-tight uppercase mb-2">Guest Identity</h2>
                            <p className="text-white/40 text-[10px] uppercase tracking-[0.2em]">Personalizing your IFC 2026 Experience</p>
                        </div>

                        <form onSubmit={handleOnboardingSubmit} className="space-y-8">
                            <div className="space-y-3">
                                <label className="text-white/30 text-[9px] uppercase font-black tracking-widest ml-4">Full Name</label>
                                <input 
                                    type="text" 
                                    required
                                    value={onboardingData.name}
                                    onChange={(e) => setOnboardingData({...onboardingData, name: e.target.value})}
                                    placeholder="Enter your name"
                                    className="w-full bg-white/5 border border-white/5 rounded-lg px-6 py-4 text-white focus:outline-none focus:border-indigo/50 transition-all font-light"
                                />
                            </div>

                            <div className="space-y-3">
                                <label className="text-white/30 text-[9px] uppercase font-black tracking-widest ml-4">Gender</label>
                                <div className="grid grid-cols-2 gap-4">
                                    <button 
                                        type="button"
                                        onClick={() => setOnboardingData({...onboardingData, gender: 'male'})}
                                        className={`py-4 rounded-lg border transition-all flex items-center justify-center gap-3 uppercase text-[10px] font-black tracking-widest ${onboardingData.gender === 'male' ? 'bg-indigo border-indigo text-midnight' : 'bg-white/5 border-white/5 text-white/40 hover:bg-white/10'}`}
                                    >
                                        <i className="fas fa-mars"></i> Male
                                    </button>
                                    <button 
                                        type="button"
                                        onClick={() => setOnboardingData({...onboardingData, gender: 'female'})}
                                        className={`py-4 rounded-lg border transition-all flex items-center justify-center gap-3 uppercase text-[10px] font-black tracking-widest ${onboardingData.gender === 'female' ? 'bg-indigo border-indigo text-midnight' : 'bg-white/5 border-white/5 text-white/40 hover:bg-white/10'}`}
                                    >
                                        <i className="fas fa-venus"></i> Female
                                    </button>
                                </div>
                            </div>

                            <button type="submit" className="w-full evenza-btn !py-5 !rounded-lg bg-grad-evenza shadow-violet mt-4 flex items-center justify-center text-center">
                                Initialize Assistant
                            </button>
                        </form>
                    </div>
                </div>
            );
        }

        return (
            <div className="flex-grow flex flex-col items-center relative z-10 w-full animate-fade-in h-full">
                {/* Header Status Bar (Glassmorphic) */}
                <div className="fixed top-[72px] lg:top-[88px] left-0 w-full z-40 bg-midnight/20 backdrop-blur-3xl border-b border-white/5 py-2 md:py-3 px-4 md:px-6 flex items-center justify-between">
                    <div className="flex items-center gap-6">
                        <span className="text-[8px] md:text-[9px] font-black uppercase tracking-[0.2em] md:tracking-[0.4em] text-indigo flex items-center gap-2">
                            <span className="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-ping"></span> Live Support Active
                        </span>
                    </div>
                    <div className="flex items-center gap-3">
                        <div className="flex items-center gap-2 bg-white/5 border border-white/10 px-2 md:px-3 py-1 rounded-full">
                            <span className="text-[7px] md:text-[8px] font-black uppercase tracking-widest text-white/40">Usage</span>
                            <span className={`text-[8px] md:text-[9px] font-black ${usageCount >= dailyLimit ? 'text-red-400' : 'text-indigo'}`}>{usageCount}/{dailyLimit}</span>
                        </div>
                    </div>
                </div>

                <div className="max-w-4xl mx-auto pt-32 pb-[320px] px-4 md:px-6 w-full overflow-y-auto space-y-8 custom-scrollbar scroll-smooth">
                    {messages.map((msg, idx) => (
                        <div key={idx} className={`flex items-end gap-3 md:gap-4 animate-fade-up ${msg.role === 'user' ? 'flex-row-reverse' : ''}`}>
                            <div className={`w-8 h-8 md:w-10 md:h-10 rounded-full ${msg.role === 'user' ? 'bg-indigo border border-white/10 shadow-indigo/20 overflow-hidden' : 'bg-white/5 border border-white/5'} flex items-center justify-center ${msg.role === 'user' ? 'text-midnight' : 'text-white'} shrink-0 shadow-lg mb-1`}>
                                {msg.role === 'user' ? (
                                    <img src={`assets/img/participants/${guestAvatar}`} className="w-full h-full object-cover" alt="Guest" />
                                ) : (
                                    <i className="fas fa-headset text-sm"></i>
                                )}
                            </div>
                            
                            <div className={`flex flex-col ${msg.role === 'user' ? 'items-end' : 'items-start'} w-[88%] md:w-auto md:max-w-[70%]`}>
                                <div className={`w-full px-4 md:px-6 py-2 shadow-xl ${msg.role === 'user' ? 'bg-indigo text-midnight rounded-[18px] rounded-br-[4px]' : 'bg-white/5 backdrop-blur-3xl border border-white/10 text-white/80 rounded-[18px] rounded-bl-[4px]'}`}>
                                    <h4 className={`text-[9px] md:text-[10px] font-black uppercase tracking-[0.2em] mb-2 opacity-50 ${msg.role === 'user' ? 'text-midnight' : 'text-indigo'}`}>
                                        {msg.role === 'user' ? userMeta.name : 'IFC Assistant'}
                                    </h4>
                                    <div className={`text-[15px] md:text-base font-light leading-relaxed prose prose-invert prose-p:leading-relaxed prose-p:mb-3 last:prose-p:mb-0 max-w-none ${msg.role === 'user' ? 'text-midnight/90' : 'text-white/90'}`}>
                                        <div className="block whitespace-pre-wrap break-words" dangerouslySetInnerHTML={{ __html: msg.text.replace(/\*\*(.*?)\*\*/g, '<b class=\"font-bold\">$1</b>') }} />
                                        {msg.isStreaming && (
                                            <span className="inline-flex gap-1 mt-2 align-middle">
                                                <span className="w-1.5 h-1.5 bg-white/40 rounded-full animate-bounce [animation-delay:-0.3s]"></span>
                                                <span className="w-1.5 h-1.5 bg-white/40 rounded-full animate-bounce [animation-delay:-0.15s]"></span>
                                                <span className="w-1.5 h-1.5 bg-white/40 rounded-full animate-bounce"></span>
                                            </span>
                                        )}
                                    </div>
                                </div>
                                
                                {/* Thinking Status - Contextualized under AI bubble */}
                                {msg.role === 'user' && idx === messages.length - 1 && isThinking && (
                                    <div className="flex items-center gap-3 mt-4 animate-pulse transition-all duration-500 ml-4">
                                        <div className="w-1.5 h-1.5 bg-indigo rounded-full shadow-[0_0_8px_rgba(0,208,156,0.8)]"></div>
                                        <span className="text-white/30 text-[8px] uppercase font-black tracking-widest italic">
                                            {thinkingText}
                                        </span>
                                    </div>
                                )}

                                {msg.hotels && msg.hotels.length > 0 && (
                                    <div className="mt-6 w-full overflow-x-auto pb-4 scroll-hide flex gap-4 animate-fade-up">
                                        {msg.hotels.map((h, i) => (
                                            <HotelCard key={i} hotel={h} />
                                        ))}
                                    </div>
                                )}

                                {msg.speakers && msg.speakers.length > 0 && (
                                    <div className="mt-6 w-full overflow-x-auto pb-4 scroll-hide flex gap-4 animate-fade-up">
                                        {msg.speakers.map((s, i) => (
                                            <SpeakerCard key={i} speaker={s} />
                                        ))}
                                    </div>
                                )}
                            </div>
                        </div>
                    ))}
                    <div ref={messagesEndRef} />
                </div>

                {/* Interaction Hub: Quick Prompts & Input */}
                <div className="fixed bottom-0 left-0 w-full z-50 px-4 pb-8 pt-20 bg-gradient-to-t from-midnight via-midnight/90 to-transparent pointer-events-none">
                    <div className="max-w-3xl mx-auto flex flex-col gap-6 pointer-events-auto">
                        
                        {/* Quick Prompt Tags: Small Badges in Horizontal Slider */}
                        {messages.length <= 1 && (
                            <div className="flex overflow-x-auto gap-2 pb-4 no-scrollbar scroll-smooth snap-x snap-mandatory pointer-events-auto items-center">
                                {prompts.map((p, i) => (
                                    <button 
                                        key={i} 
                                        onClick={() => handleSend(p.label)}
                                        className="flex items-center gap-2 px-3 py-1.5 bg-white/5 border border-white/10 rounded-lg hover:bg-indigo/20 hover:border-indigo/40 transition-all group shrink-0 whitespace-nowrap active:scale-95 shadow-lg snap-start"
                                    >
                                        <i className={`fas fa-${p.icon} text-[8px] text-indigo group-hover:scale-110 transition-transform`}></i>
                                        <span className="text-white/60 text-[8px] font-black tracking-[0.2em] group-hover:text-white uppercase">
                                            {p.label}
                                        </span>
                                    </button>
                                ))}
                            </div>
                        )}

                        <form onSubmit={(e) => { e.preventDefault(); handleSend(); }} className="bg-white/5 backdrop-blur-3xl border border-white/10 rounded-lg p-1.5 flex items-center shadow-2xl transition-all focus-within:border-indigo/50 group pointer-events-auto">
                            <input 
                                type="text" 
                                value={inputValue}
                                onChange={(e) => setInputValue(e.target.value)}
                                className="w-full bg-transparent py-3 md:py-0 px-6 md:px-8 text-white text-sm md:text-base placeholder:text-white/20 focus:outline-none transition-all font-light" 
                                placeholder={usageCount >= dailyLimit ? "Daily quota reached" : "Chat with our assistant for inquiries"}
                                disabled={isThinking || messages.some(m => m.isStreaming) || usageCount >= dailyLimit}
                                autoFocus
                            />
                            {(isThinking || messages.some(m => m.isStreaming)) ? (
                                <button 
                                    type="button" 
                                    onClick={handleStop}
                                    className="w-8 h-8 md:w-10 md:h-10 bg-red-500 text-white rounded-lg flex items-center justify-center hover:scale-105 transition-all active:scale-95 shadow-lg shrink-0 mr-1 animate-pulse"
                                >
                                    <i className="fas fa-stop text-[10px] md:text-sm"></i>
                                </button>
                            ) : (
                                <button 
                                    type="submit" 
                                    disabled={usageCount >= dailyLimit}
                                    className={`w-8 h-8 md:w-10 md:h-10 rounded-full flex items-center justify-center hover:scale-105 transition-all active:scale-95 shadow-lg shrink-0 mr-1 ${usageCount >= dailyLimit ? 'bg-white/5 text-white/20' : 'bg-white text-midnight group-focus-within:bg-indigo group-focus-within:text-midnight'}`}
                                >
                                    <i className="fas fa-arrow-up text-[10px] md:text-sm"></i>
                                </button>
                            )}
                        </form>

                        {/* AI Disclaimer & Support */}
                        <div className="mt-2 flex items-center justify-center gap-2 text-[12px] md:text-[12px] font-normal text-white/20 px-6 text-center leading-relaxed">
                            <i className="fas fa-exclamation-triangle text-amber-500/40"></i>
                            <span>Ai disclaimer: AI may provide inaccurate information. For official confirmation or urgent inquiries: <a href="tel:+2347068829299" className="text-white/40">+234 706 8829 299</a></span>
                        </div>
                    </div>
                </div>
            </div>
        );
    };

    const root = ReactDOM.createRoot(document.getElementById('ai-chat-root'));
    root.render(<AiChatApp />);
</script>

<script src="https://kit.fontawesome.com/your-kit-id.js" crossorigin="anonymous"></script>
</body>
</html>
