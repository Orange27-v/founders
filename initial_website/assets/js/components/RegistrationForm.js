const { useState, useEffect } = React;

const RegistrationForm = () => {
    const [formData, setFormData] = useState({
        title: '',
        fname: '',
        lname: '',
        email: '',
        phone: '',
        organisation: '',
        country: '',
        state: '',
        attendance_type: 'live'
    });

    const [isSubmitting, setIsSubmitting] = useState(false);
    const [toastMessage, setToastMessage] = useState(window.REGISTRATION_ERROR || '');
    const [isToastVisible, setIsToastVisible] = useState(!!window.REGISTRATION_ERROR);

    // Using global locationData from locationData.js
    const data = window.locationData || { countries: [], states: {} };

    useEffect(() => {
        if (isToastVisible) {
            const timer = setTimeout(() => {
                setIsToastVisible(false);
            }, 5000);
            return () => clearTimeout(timer);
        }
    }, [isToastVisible]);

    const handleChange = (e) => {
        const { name, value } = e.target;
        setFormData(prev => ({
            ...prev,
            [name]: value,
            ...(name === 'country' ? { state: '' } : {})
        }));
    };

    const validateForm = () => {
        // Email Validation (RFC Compliant)
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(formData.email)) {
            setToastMessage("Sector Alert: Invalid email frequency detected.");
            setIsToastVisible(true);
            return false;
        }

        // Phone Validation (10-15 Digits)
        const phoneRegex = /^\+?[0-9]{10,15}$/;
        if (!phoneRegex.test(formData.phone)) {
            setToastMessage("Sector Alert: Invalid phone frequency. Use 10-15 digits.");
            setIsToastVisible(true);
            return false;
        }

        return true;
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        
        if (!validateForm()) return;

        setIsSubmitting(true);
        
        try {
            const bodyData = new FormData();
            Object.keys(formData).forEach(key => bodyData.append(key, formData[key]));
            bodyData.append('ajax', 'true');

            const response = await fetch('registered.php', {
                method: 'POST',
                body: bodyData
            });

            const result = await response.json();

            if (result.status === 'success') {
                // Success: Redirect to the high-fidelity Gateway Pass
                window.location.href = `registered.php?id=${result.id}&force_view=true`;
            } else {
                setToastMessage(`Sector Alert: ${result.message}`);
                setIsToastVisible(true);
                setIsSubmitting(false);
            }
        } catch (error) {
            setToastMessage("Connection Error: The server could not be reached.");
            setIsToastVisible(true);
            setIsSubmitting(false);
        }
    };

    return (
        <form onSubmit={handleSubmit} className="space-y-6 animate-fade-in text-left">
            {/* Apostolic Toast System (Top-Anchored) */}
            {toastMessage && (
                <div className={`fixed bottom-10 right-6 lg:right-10 z-[500] w-full max-w-sm px-6 ${isToastVisible ? 'toast-bottom-active' : 'toast-bottom-exit'} pointer-events-none`}>
                    <div className="bg-rose-500 text-white p-5 rounded-[4px] shadow-2xl shadow-rose-500/30 flex items-center justify-between pointer-events-auto">
                        <div className="flex items-center gap-4">
                            <i className="fas fa-circle-exclamation"></i>
                            <p className="text-[10px] font-black uppercase tracking-widest">{toastMessage}</p>
                        </div>
                        <button type="button" onClick={() => setIsToastVisible(false)} className="opacity-40 hover:opacity-100 transition-opacity">
                            <i className="fas fa-xmark"></i>
                        </button>
                    </div>
                </div>
            )}

            <div className="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-6">
                {/* First Name & Last Name */}
                <div class="space-y-2.5">
                    <label class="text-midnight/60 text-[9px] font-black uppercase tracking-[0.3em]">First name</label>
                    <input 
                        type="text" name="fname" required value={formData.fname} onChange={handleChange}
                        className="w-full bg-white border border-slate-200 rounded-[4px] py-4 px-6 text-midnight text-sm focus:border-indigo transition-all outline-none placeholder:text-slate-300 font-medium" 
                        placeholder="Alex" 
                    />
                </div>
                <div class="space-y-2.5">
                    <label class="text-midnight/60 text-[9px] font-black uppercase tracking-[0.3em]">Last name</label>
                    <input 
                        type="text" name="lname" required value={formData.lname} onChange={handleChange}
                        className="w-full bg-white border border-slate-200 rounded-[4px] py-4 px-6 text-midnight text-sm focus:border-indigo transition-all outline-none placeholder:text-slate-300 font-medium" 
                        placeholder="Parkinson" 
                    />
                </div>

                {/* Email (Full Width) */}
                <div class="space-y-2.5 md:col-span-2">
                    <label class="text-midnight/60 text-[9px] font-black uppercase tracking-[0.3em]">Direct Email</label>
                    <input 
                        type="email" name="email" required value={formData.email} onChange={handleChange}
                        className="w-full bg-white border border-slate-200 rounded-[4px] py-4 px-6 text-midnight text-sm focus:border-indigo transition-all outline-none placeholder:text-slate-300 font-medium" 
                        placeholder="alex@example.com" 
                    />
                </div>

                {/* Country & State */}
                <div class="space-y-2.5">
                    <label class="text-midnight/60 text-[9px] font-black uppercase tracking-[0.3em]">Country</label>
                    <select 
                        name="country" required value={formData.country} onChange={handleChange}
                        className="w-full bg-white border border-slate-200 rounded-[4px] py-4 px-6 text-midnight text-sm focus:border-indigo transition-all outline-none appearance-none font-medium"
                    >
                        <option value="">Select country</option>
                        {data.countries.map(c => (
                            <option key={c} value={c}>{c}</option>
                        ))}
                    </select>
                </div>
                <div class="space-y-2.5">
                    <label class="text-midnight/60 text-[9px] font-black uppercase tracking-[0.3em]">State / Province</label>
                    <select 
                        name="state" required value={formData.state} onChange={handleChange} disabled={!formData.country}
                        className="w-full bg-white border border-slate-200 rounded-[4px] py-4 px-6 text-midnight text-sm focus:border-indigo transition-all outline-none disabled:opacity-30 appearance-none font-medium"
                    >
                        <option value="">Select state</option>
                        {(data.states[formData.country] || []).map(s => (
                            <option key={s} value={s}>{s}</option>
                        ))}
                    </select>
                </div>

                {/* Phone & Organisation */}
                <div class="space-y-2.5">
                    <label class="text-midnight/60 text-[9px] font-black uppercase tracking-[0.3em]">Phone number</label>
                    <input 
                        type="tel" name="phone" required value={formData.phone} onChange={handleChange}
                        className="w-full bg-white border border-slate-200 rounded-[4px] py-4 px-6 text-midnight text-sm focus:border-indigo transition-all outline-none font-medium" 
                        placeholder="+234..." 
                    />
                </div>
                <div class="space-y-2.5">
                    <label class="text-midnight/60 text-[9px] font-black uppercase tracking-[0.3em]">Organisation / Ministry</label>
                    <input 
                        type="text" name="organisation" required value={formData.organisation} onChange={handleChange}
                        className="w-full bg-white border border-slate-200 rounded-[4px] py-4 px-6 text-midnight text-sm focus:border-indigo transition-all outline-none font-medium" 
                        placeholder="Company Name" 
                    />
                </div>

                {/* Assignment & Deployment Mode */}
                <div class="space-y-2.5 md:col-span-2">
                    <label className="text-midnight/40 text-[9px] font-black uppercase tracking-[0.3em] mb-3 block">Job Title</label>
                    <select 
                        name="title" required value={formData.title} onChange={handleChange}
                        className="w-full bg-white border border-slate-200 rounded-[4px] py-4 px-6 text-midnight text-sm focus:border-indigo transition-all outline-none appearance-none font-medium"
                    >
                        <option value="">Select Title</option>
                        {["C.E.O", "Founder", "General Overseer", "Pastor", "Minister", "Manager", "Professional"].map(t => (
                            <option key={t} value={t}>{t}</option>
                        ))}
                    </select>
                </div>

                {/* Deployment Mode (Full Width Radios) */}
                <div className="md:col-span-2 space-y-4 pt-6">
                    <div className="text-indigo text-[10px] font-black uppercase tracking-[0.5em] mb-4">Participant Details</div>
                    <label className="text-midnight/40 text-[9px] font-black uppercase tracking-[0.3em] mb-3 block">Attendance Type</label>
                    <div className="flex gap-4">
                        {[
                            { id: 'live', label: 'In-Person' },
                            { id: 'online', label: 'Online' }
                        ].map(mode => (
                            <label key={mode.id} className={`flex-1 flex flex-col items-center justify-center p-6 border rounded-[4px] cursor-pointer transition-all ${formData.attendance_type === mode.id ? 'border-indigo bg-indigo/5 text-indigo shadow-md shadow-indigo/5' : 'border-soft hover:bg-section text-slate-400'}`}>
                                <input type="radio" name="attendance_type" value={mode.id} checked={formData.attendance_type === mode.id} onChange={handleChange} className="sr-only" />
                                <span className="text-[9px] font-black uppercase tracking-[0.2em]">{mode.label}</span>
                            </label>
                        ))}
                    </div>
                </div>
            </div>

            <div className="pt-10">
                <button 
                    type="submit" disabled={isSubmitting}
                    className="w-full py-5 bg-midnight text-white hover:bg-indigo hover:text-midnight rounded-[4px] font-black text-[12px] uppercase tracking-widest flex items-center justify-center gap-3 transition-all shadow-xl shadow-indigo/20"
                >
                    {isSubmitting ? "GETTING STARTED..." : "GET STARTED"} <i className="fas fa-arrow-right text-[10px]"></i>
                </button>
            </div>
        </form>
    );
};

const rootElement = document.getElementById('registration-root');
if (rootElement) {
    const root = ReactDOM.createRoot(rootElement);
    root.render(<RegistrationForm />);
}
