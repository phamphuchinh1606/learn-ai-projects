import { useState, useEffect } from 'react';
import { motion } from 'framer-motion';
import { useLanguage } from '../contexts/LanguageContext';
import { FlagUK, FlagVN } from './icons/Flags';

const Navbar = () => {
    const { language, setLanguage, t } = useLanguage();
    const [activeSection, setActiveSection] = useState('about');

    useEffect(() => {
        const handleScroll = () => {
            const sections = ['about', 'core-competencies', 'skills', 'projects', 'experience', 'education', 'contact'];
            const scrollPosition = window.scrollY + 100;

            for (const section of sections) {
                const element = document.getElementById(section);
                if (element) {
                    const offsetTop = element.offsetTop;
                    const offsetBottom = offsetTop + element.offsetHeight;

                    if (scrollPosition >= offsetTop && scrollPosition < offsetBottom) {
                        setActiveSection(section);
                        break;
                    }
                }
            }
        };

        window.addEventListener('scroll', handleScroll);
        handleScroll(); // Initial check

        return () => window.removeEventListener('scroll', handleScroll);
    }, []);

    const handleClick = (section: string) => {
        setActiveSection(section);
    };

    const toggleLanguage = () => {
        setLanguage(language === 'en' ? 'vi' : 'en');
    };

    return (
        <motion.nav
            initial={{ y: -100, opacity: 0, x: "-50%" }}
            animate={{ y: 0, opacity: 1, x: "-50%" }}
            transition={{ duration: 0.8 }}
            className="nav-pill"
        >
            <button
                onClick={toggleLanguage}
                className="lang-btn"
                title={language === 'en' ? "Switch to Vietnamese" : "Chuyển sang Tiếng Anh"}
            >
                {language === 'en' ? <FlagUK size={24} /> : <FlagVN size={24} />}
                <span>{language === 'en' ? 'EN' : 'VI'}</span>
            </button>
            <div className="bento-meta" style={{ gap: '20px' }}>
                <a
                    href="/#about"
                    className={`nav-link ${activeSection === 'about' ? 'nav-link-active' : ''}`}
                    onClick={() => handleClick('about')}
                >
                    {t.nav.about}
                </a>
                <a
                    href="/#core-competencies"
                    className={`nav-link ${activeSection === 'core-competencies' ? 'nav-link-active' : ''}`}
                    onClick={() => handleClick('core-competencies')}
                >
                    {t.nav.competencies}
                </a>
                <a
                    href="/#skills"
                    className={`nav-link ${activeSection === 'skills' ? 'nav-link-active' : ''}`}
                    onClick={() => handleClick('skills')}
                >
                    {t.nav.skills}
                </a>
                <a
                    href="/#projects"
                    className={`nav-link ${activeSection === 'projects' ? 'nav-link-active' : ''}`}
                    onClick={() => handleClick('projects')}
                >
                    {t.nav.projects}
                </a>
                <a
                    href="/#experience"
                    className={`nav-link ${activeSection === 'experience' ? 'nav-link-active' : ''}`}
                    onClick={() => handleClick('experience')}
                >
                    {t.nav.experience}
                </a>
                <a
                    href="/#education"
                    className={`nav-link ${activeSection === 'education' ? 'nav-link-active' : ''}`}
                    onClick={() => handleClick('education')}
                >
                    {t.nav.education}
                </a>
            </div>

            <div style={{ display: 'flex', alignItems: 'center', gap: '16px' }}>
                <a
                    href="/#contact"
                    className={`nav-link ${activeSection === 'contact' ? 'nav-link-active' : ''}`}
                    onClick={() => handleClick('contact')}
                >
                    {t.nav.contact}
                </a>

            </div>
        </motion.nav>
    );
};

export default Navbar;
