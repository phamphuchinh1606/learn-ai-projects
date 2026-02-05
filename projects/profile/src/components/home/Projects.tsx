import { motion, Variants } from 'framer-motion';
import {
    ExternalLink,
    Calendar,
    User
} from 'lucide-react';
import { Project } from '../../types/cv';

interface ProjectsProps {
    projects: Project[];
    containerVariants: Variants;
    itemVariants: Variants;
}

const Projects: React.FC<ProjectsProps> = ({ projects, containerVariants, itemVariants }) => {
    return (
        <section id="projects" className="container py-20">
            <motion.div
                initial={{ opacity: 0, y: 20 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.6 }}
            >
                <h2 className="section-title">
                    Featured <span className="text-accent">Projects</span>
                </h2>
                <p style={{
                    textAlign: 'center',
                    maxWidth: '700px',
                    margin: '0 auto 60px',
                    color: 'var(--ink-light)'
                }}>
                    Key projects showcasing technical expertise across various domains
                    including AI, marketing platforms, DeFi, and enterprise systems
                </p>
            </motion.div>

            <motion.div
                initial="hidden"
                whileInView="visible"
                viewport={{ once: true }}
                variants={containerVariants}
                className="projects-grid-enhanced"
            >
                {projects.map((project) => {
                    return (
                        <motion.div
                            key={project.id}
                            variants={itemVariants}
                            className="project-card-enhanced"
                        >
                            {/* Header with Icon */}
                            <div
                                className="project-header-enhanced"
                                style={{ background: project.bgColor }}
                            >
                                <div className="project-icon-container">
                                    <img
                                        src={project.image}
                                        alt={project.title}
                                        style={{ width: '100%', height: '100%', maxHeight: '40px', objectFit: 'cover' }}
                                    />
                                </div>
                                <div className="project-subtitle-badge">
                                    <h3 className="project-title-enhanced">{project.title}</h3>
                                </div>
                            </div>

                            {/* Content */}
                            <div className="project-content-enhanced">
                                <div className="project-meta-info">
                                    <div className="project-meta-item">
                                        <User size={14} />
                                        <span>{project.role}</span>
                                    </div>
                                    <div className="project-meta-item">
                                        <Calendar size={14} />
                                        <span>{project.period}</span>
                                    </div>
                                </div>

                                <p className="project-description-enhanced">{project.description}</p>

                                {/* Tech Tags */}
                                <div className="project-tech-tags">
                                    {project.tags.map((tag, index) => (
                                        <span
                                            key={index}
                                            className="project-tech-tag"
                                            style={{
                                                borderColor: `${project.iconColor}40`,
                                                background: `${project.iconColor}10`
                                            }}
                                        >
                                            {tag}
                                        </span>
                                    ))}
                                </div>

                                {/* Footer with Link */}
                                <a
                                    href={project.url}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="project-link-enhanced"
                                    style={{ color: project.iconColor }}
                                >
                                    <span>View Project</span>
                                    <ExternalLink size={16} />
                                </a>
                            </div>

                            {/* Accent Border */}
                            <div
                                className="project-accent-border"
                                style={{ background: project.iconColor }}
                            ></div>
                        </motion.div>
                    );
                })}
            </motion.div>
        </section>
    );
};

export default Projects;
