import { motion, Variants } from 'framer-motion';
import { Zap, ArrowRight, Code2, Server, Database, Users, Sparkles, Download, LucideIcon } from 'lucide-react';
import { ProfessionalSummary as SummaryType } from '../../types/cv';

// Map icon strings to components map if needed
const iconMap: Record<string, LucideIcon> = {
    Code2, Server, Database, Users, Sparkles
};

interface ProfessionalSummaryProps {
    summary: SummaryType;
    containerVariants: Variants;
    itemVariants: Variants;
}

const ProfessionalSummary: React.FC<ProfessionalSummaryProps> = ({ summary, containerVariants, itemVariants }) => {
    return (
        <section className="container py-10">
            <div className="hero-grid">
                <motion.div
                    initial="hidden"
                    animate="visible"
                    variants={containerVariants}
                >
                    <motion.div variants={itemVariants} className="hero-badge">
                        <Zap size={16} /> Open to Work 2026/03
                    </motion.div>
                    <motion.h1 variants={itemVariants} className="hero-title">
                        {summary.experienceYears}+ Year <br />
                        <span className="text-accent">Experience</span>
                    </motion.h1>
                    <motion.p variants={itemVariants} className="hero-desc">
                        {summary.description}
                    </motion.p>
                    <motion.div variants={itemVariants} style={{ display: 'flex', gap: '16px', flexWrap: 'wrap' }}>
                        <a
                            href="/data/Pham_Phu_Chinh_CV.pdf"
                            download="Pham_Phu_Chinh_CV.pdf"
                            className="btn-primary"
                            style={{
                                background: 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                                position: 'relative',
                                overflow: 'hidden',
                                boxShadow: '0 8px 32px rgba(102, 126, 234, 0.4)',
                                border: 'none'
                            }}
                        >
                            <Download size={20} />
                            Download CV
                        </a>
                        <a href="#projects" className="btn-primary">
                            View Projects <ArrowRight size={20} />
                        </a>
                        <a href="#contact" className="btn-primary" style={{ background: 'var(--paper)', color: 'var(--ink)', border: '1px solid var(--border)', boxShadow: 'none' }}>
                            Contact Me
                        </a>
                    </motion.div>
                </motion.div>

                <motion.div
                    initial={{ opacity: 0, scale: 0.9, rotate: 6 }}
                    animate={{ opacity: 1, scale: 1, rotate: 3 }}
                    transition={{ duration: 0.8, delay: 0.2 }}
                    className="hero-image-wrapper"
                >
                    {/* Highlights Card */}
                    <div className="hero-image-card" style={{ padding: '40px', display: 'flex', flexDirection: 'column', gap: '24px', minHeight: '400px', justifyContent: 'center' }}>
                        {summary.highlights.map((highlight, index) => {
                            const Icon = iconMap[highlight.icon] || Zap;
                            return (
                                <div key={index} style={{ display: 'flex', alignItems: 'center', gap: '16px' }}>
                                    <div style={{ padding: '12px', background: highlight.bgColor, borderRadius: '12px', color: highlight.color }}>
                                        <Icon size={32} />
                                    </div>
                                    <div>
                                        <h4 style={{ fontSize: '1.25rem' }}>{highlight.title}</h4>
                                        <p style={{ fontSize: '0.875rem' }}>{highlight.subtitle}</p>
                                    </div>
                                </div>
                            );
                        })}
                    </div>
                </motion.div>
            </div>
        </section>
    );
};

export default ProfessionalSummary;
