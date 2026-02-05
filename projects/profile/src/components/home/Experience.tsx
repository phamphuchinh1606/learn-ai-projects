import React, { useState } from 'react';
import { motion, Variants } from 'framer-motion';
import { Experience as ExperienceType } from '../../types/cv';
import { ChevronDown, ChevronUp, MapPin, Briefcase } from 'lucide-react';

interface ExperienceProps {
    experience: ExperienceType[];
    containerVariants: Variants;
    itemVariants: Variants;
}

const Experience: React.FC<ExperienceProps> = ({ experience, containerVariants, itemVariants }) => {
    // All items expanded by default
    const [expandedIndices, setExpandedIndices] = useState<number[]>(
        experience.map((_, index) => index)
    );

    const toggleExpand = (index: number) => {
        setExpandedIndices(prev =>
            prev.includes(index)
                ? prev.filter(i => i !== index)
                : [...prev, index]
        );
    };

    const getTypeColor = (type: string) => {
        const colors: { [key: string]: string } = {
            leadership: '#38bdf8',
            architecture: '#a855f7',
            ai: '#22c55e',
            performance: '#f59e0b',
            system: '#3b82f6',
            platform: '#ec4899',
            foundation: '#10b981'
        };
        return colors[type] || '#94a3b8';
    };

    return (
        <section id="experience" className="container py-20">
            <motion.div
                initial={{ opacity: 0, y: 20 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.6 }}
            >
                <h2 className="section-title">
                    Journey <span className="text-accent">of</span> <span className="text-accent">Experience</span>
                </h2>
                <p style={{ textAlign: 'center', maxWidth: '700px', margin: '0 auto 60px', color: 'var(--ink-light)' }}>
                    Over 12 years of software development experience, from Developer to Team Lead, working with diverse technologies and leading large-scale projects.
                </p>
            </motion.div>

            <div style={{ maxWidth: '1000px', margin: '0 auto' }}>
                <motion.div
                    initial="hidden"
                    whileInView="visible"
                    viewport={{ once: true }}
                    variants={containerVariants}
                >
                    {experience.map((exp, index) => {
                        const isExpanded = expandedIndices.includes(index);
                        const isLatest = index === 0;

                        return (
                            <motion.div
                                key={index}
                                variants={itemVariants}
                                className="experience-card-wrapper"
                            >
                                <div
                                    className={`experience-card ${isLatest ? 'experience-card-latest' : ''}`}
                                    onClick={() => toggleExpand(index)}
                                    style={{ cursor: 'pointer' }}
                                >
                                    {/* Header */}
                                    <div className="experience-header">
                                        <div className="timeline-dot-large">
                                            <Briefcase size={16} />
                                        </div>

                                        <div className="experience-header-content">
                                            <div className="experience-top-row">
                                                <div>
                                                    <div className="experience-year-badge">
                                                        {exp.year}
                                                    </div>
                                                    <h3 className="experience-role">{exp.role}</h3>
                                                    <div className="experience-company-row">
                                                        <span className="experience-company">{exp.company}</span>
                                                        <span className="experience-location">
                                                            <MapPin size={14} style={{ marginRight: '4px' }} />
                                                            {exp.location}
                                                        </span>
                                                    </div>
                                                </div>
                                                <button className="expand-button">
                                                    {isExpanded ? <ChevronUp size={24} /> : <ChevronDown size={24} />}
                                                </button>
                                            </div>

                                            <p className="experience-description">{exp.description}</p>

                                            {/* Highlights - Always visible */}
                                            <div className="experience-highlights">
                                                {exp.highlights.map((highlight, hIndex) => (
                                                    <div
                                                        key={hIndex}
                                                        className="highlight-badge"
                                                        style={{
                                                            borderColor: getTypeColor(highlight.type),
                                                            background: `${getTypeColor(highlight.type)}15`
                                                        }}
                                                    >
                                                        <span className="highlight-icon">{highlight.icon}</span>
                                                        <span className="highlight-text">{highlight.text}</span>
                                                    </div>
                                                ))}
                                            </div>
                                        </div>
                                    </div>

                                    {/* Expanded Content */}
                                    {isExpanded && (
                                        <motion.div
                                            initial={{ opacity: 0, height: 0 }}
                                            animate={{ opacity: 1, height: 'auto' }}
                                            exit={{ opacity: 0, height: 0 }}
                                            transition={{ duration: 0.3 }}
                                            className="experience-expanded"
                                        >
                                            {/* Responsibilities */}
                                            <div className="experience-section">
                                                <h4 className="experience-section-title">
                                                    <span className="section-icon">📋</span>
                                                    Key Responsibilities
                                                </h4>
                                                <ul className="responsibilities-list">
                                                    {exp.responsibilities.map((resp, rIndex) => (
                                                        <li key={rIndex}>
                                                            <span className="bullet">▸</span>
                                                            {resp}
                                                        </li>
                                                    ))}
                                                </ul>
                                            </div>

                                            {/* Projects */}
                                            <div className="experience-section">
                                                <h4 className="experience-section-title">
                                                    <span className="section-icon">🚀</span>
                                                    Projects Involved
                                                </h4>
                                                <div className="projects-grid">
                                                    {exp.projects.map((project, pIndex) => (
                                                        <div key={pIndex} className="project-card-mini">
                                                            <div className="project-name">{project.name}</div>
                                                            <div className="project-desc">{project.desc}</div>
                                                        </div>
                                                    ))}
                                                </div>
                                            </div>

                                            {/* Technologies */}
                                            <div className="experience-section">
                                                <h4 className="experience-section-title">
                                                    <span className="section-icon">⚙️</span>
                                                    Technologies Used
                                                </h4>
                                                <div className="tech-tags">
                                                    {exp.technologies.map((tech, tIndex) => (
                                                        <span key={tIndex} className="tech-tag">
                                                            {tech}
                                                        </span>
                                                    ))}
                                                </div>
                                            </div>
                                        </motion.div>
                                    )}
                                </div>
                            </motion.div>
                        );
                    })}
                </motion.div>
            </div>
        </section>
    );
};

export default Experience;
