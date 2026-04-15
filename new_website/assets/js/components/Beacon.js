const { useState, useEffect, useRef } = React;

const Beacon = () => {
    const [isOpen, setIsOpen] = useState(false);
    const [messages, setMessages] = useState([
        { text: "Welcome, Visionary. I am The Beacon. How can I assist you in navigating the divine mandate of IFC 2026 today?", type: "bot" }
    ]);
    const [inputValue, setInputValue] = useState("");
    const messagesEndRef = useRef(null);

    const scrollToBottom = () => {
        messagesEndRef.current?.scrollIntoView({ behavior: "smooth" });
    };

    useEffect(() => {
        scrollToBottom();
    }, [messages]);

    const handleSend = () => {
        if (!inputValue.trim()) return;

        const newUserMessage = { text: inputValue, type: "user" };
        setMessages(prev => [...prev, newUserMessage]);
        setInputValue("");

        // Simulated AI Response logic
        setTimeout(() => {
            const botResponse = getAIResponse(inputValue);
            setMessages(prev => [...prev, { text: botResponse, type: "bot" }]);
        }, 800);
    };

    const getAIResponse = (query) => {
        const q = query.toLowerCase();
        if (q.includes("theme")) return "The theme for IFC 2026 is **Territorial Enlargement**, focusing on the divine mandate for pinoeers and visionaries to step into global influence.";
        if (q.includes("register")) return "You can establish your presence by clicking the **Register Now** button in the navigation bar.";
        if (q.includes("speaker")) return "We have a convergence of global trailblazers including Bishop David Oyedepo and Pastor David Ibiyeomie.";
        return "That is a significant inquiry. I recommend exploring our 'Igniting Vision' sections or speaking with a staff member at the command centre.";
    };

    const suggestions = ["Mandate Info", "Registration", "Leaders"];

    return (
        <div className="fixed bottom-8 right-8 z-[2000]">
            {/* Toggle Button */}
            {!isOpen && (
                <div 
                    onClick={() => setIsOpen(true)}
                    className="flex items-center gap-6 px-10 py-6 bg-white text-midnight font-black rounded-premium shadow-evenza cursor-pointer transition-all hover:scale-105 active:scale-95 animate-float border border-indigo/5 group"
                >
                    <i className="fas fa-tower-broadcast text-indigo group-hover:rotate-12 transition-transform shadow-sm"></i>
                    <span className="font-heading tracking-[0.3em] text-[10px] uppercase">Establish Contact</span>
                </div>
            )}

            {/* AI Drawer: The Evenza Interface */}
            <div className={`absolute bottom-0 right-0 w-[440px] h-[680px] bg-white/80 rounded-premium shadow-evenza flex flex-col transition-all duration-700 ease-[cubic-bezier(0.23,1,0.32,1)] border border-indigo/10 overflow-hidden backdrop-blur-3xl ${isOpen ? 'translate-y-0 opacity-100' : 'translate-y-[120%] opacity-0 pointer-events-none'}`}>
                {/* Header */}
                <div className="p-10 bg-midnight text-white flex justify-between items-center relative overflow-hidden">
                    <div className="absolute inset-0 bg-indigo/10 opacity-30"></div>
                    <div className="flex items-center gap-6 relative z-10">
                        <div className="w-12 h-12 bg-white/10 rounded-premium flex items-center justify-center border border-white/20">
                            <i className="fas fa-radar text-indigo text-2xl"></i>
                        </div>
                        <div>
                            <h4 className="font-heading font-black text-sm tracking-[0.2em] leading-none text-white uppercase italic">THE BEACON</h4>
                            <p className="font-mono text-[9px] text-white/40 uppercase tracking-[0.3em] mt-3 font-bold">Evenza Protocol V2.6</p>
                        </div>
                    </div>
                    <button onClick={() => setIsOpen(false)} className="text-white/30 hover:text-white transition-colors relative z-10">
                        <i className="fas fa-circle-xmark text-2xl"></i>
                    </button>
                </div>

                {/* Messages */}
                <div className="flex-1 p-10 overflow-y-auto space-y-10 font-body text-sm bg-slate-50/30 custom-scrollbar">
                    {messages.map((msg, idx) => (
                        <div key={idx} className={`max-w-[90%] p-7 rounded-premium leading-relaxed animate-fade-in border shadow-sm ${msg.type === 'bot' ? 'bg-white text-midnight/60 border-indigo/5 rounded-bl-none self-start font-light italic' : 'bg-midnight text-white border-white/10 rounded-br-none self-end ml-auto font-black shadow-evenza'}`}>
                            <p dangerouslySetInnerHTML={{ __html: msg.text.replace(/\*\*(.*?)\*\*/g, '<strong class="text-indigo">$1</strong>') }}></p>
                        </div>
                    ))}
                    <div ref={messagesEndRef} />
                </div>

                {/* Suggestions */}
                <div className="px-10 py-6 flex gap-4 flex-wrap bg-white/50 border-t border-indigo/5">
                    {suggestions.map((s, idx) => (
                        <button 
                            key={idx}
                            onClick={() => {
                                setInputValue(`Requesting protocol on ${s.toLowerCase()}...`);
                                setTimeout(handleSend, 100);
                            }}
                            className="px-6 py-3 rounded-premium border border-indigo/10 text-[9px] font-black text-indigo/40 hover:border-indigo hover:text-indigo transition-all uppercase tracking-[0.4em] bg-white shadow-sm"
                        >
                            {s}
                        </button>
                    ))}
                </div>

                {/* Footer / Input */}
                <div className="p-10 border-t border-indigo/5 bg-white flex gap-5">
                    <input 
                        type="text" 
                        value={inputValue}
                        onChange={(e) => setInputValue(e.target.value)}
                        onKeyPress={(e) => e.key === 'Enter' && handleSend()}
                        className="flex-1 px-10 py-5 rounded-premium border border-indigo/10 bg-slate-50 text-midnight focus:bg-white focus:border-indigo outline-none text-sm transition-all placeholder:text-midnight/20 tracking-tight"
                        placeholder="Establish command query..." 
                    />
                    <button 
                        onClick={handleSend}
                        className="w-16 h-16 bg-grad-evenza text-white rounded-premium flex items-center justify-center hover:scale-105 transition-all shadow-violet active:scale-90 flex-shrink-0"
                    >
                        <i className="fas fa-paper-plane text-xs"></i>
                    </button>
                </div>
            </div>
        </div>
    );
};

// Render the component
const rootElement = document.getElementById('beacon-root');
if (rootElement) {
    const root = ReactDOM.createRoot(rootElement);
    root.render(<Beacon />);
}
