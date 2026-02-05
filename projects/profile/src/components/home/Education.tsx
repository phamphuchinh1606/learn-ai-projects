import { motion, Variants } from 'framer-motion';
import { Education as EducationType } from '../../types/cv';
import { GraduationCap, MapPin, Calendar } from 'lucide-react';

interface EducationProps {
    education: EducationType[];
    containerVariants: Variants;
    itemVariants: Variants;
}

const Education: React.FC<EducationProps> = ({ education, containerVariants, itemVariants }) => {
    return (
        <section id="education" className="container py-20">
            <motion.div
                initial={{ opacity: 0, y: 20 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.6 }}
            >
                <h2 className="section-title">
                    Education <span className="text-accent">Background</span>
                </h2>
                <p style={{ textAlign: 'center', maxWidth: '700px', margin: '0 auto 60px', color: 'var(--ink-light)' }}>
                    Academic foundation in Information Technology and Software Engineering
                </p>
            </motion.div>

            <div style={{ maxWidth: '900px', margin: '0 auto' }}>
                <motion.div
                    initial="hidden"
                    whileInView="visible"
                    viewport={{ once: true }}
                    variants={containerVariants}
                >
                    {education.map((edu, index) => (
                        <motion.div
                            key={index}
                            variants={itemVariants}
                            className="education-card-wrapper"
                        >
                            <div className="education-card">
                                {/* Left side - Icon */}
                                <div className="education-icon-wrapper">
                                    <div className="education-icon-large">
                                        <GraduationCap size={32} />
                                    </div>
                                </div>

                                {/* Right side - Content */}
                                <div className="education-content">
                                    <div className="education-header">
                                        <div>
                                            <div className="education-period-badge">
                                                <Calendar size={14} style={{ marginRight: '6px' }} />
                                                {edu.period}
                                            </div>
                                            <h3 className="education-degree">{edu.degree}</h3>
                                            <div className="education-major">{edu.major}</div>
                                            <div className="education-university-row">
                                                <span className="education-university">{edu.university}</span>
                                                <span className="education-location">
                                                    <MapPin size={14} style={{ marginRight: '4px' }} />
                                                    {edu.location}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    {/* Highlights */}
                                    {edu.highlights && edu.highlights.length > 0 && (
                                        <div className="education-highlights">
                                            <div className="education-highlights-title">Key Areas of Study</div>
                                            <div className="education-highlights-grid">
                                                {edu.highlights.map((highlight, hIndex) => (
                                                    <div key={hIndex} className="education-highlight-item">
                                                        <span className="education-highlight-icon">{highlight.icon}</span>
                                                        <span className="education-highlight-text">{highlight.text}</span>
                                                    </div>
                                                ))}
                                            </div>
                                        </div>
                                    )}
                                </div>
                            </div>
                        </motion.div>
                    ))}
                </motion.div>
            </div>
        </section>
    );
};

export default Education;
