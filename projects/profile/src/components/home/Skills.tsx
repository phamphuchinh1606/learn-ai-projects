import { motion, Variants } from 'framer-motion';
import { Skills as SkillsType } from '../../types/cv';

interface SkillsProps {
    skills: SkillsType;
    containerVariants: Variants;
    itemVariants: Variants;
}

const Skills: React.FC<SkillsProps> = ({ skills, containerVariants, itemVariants }) => {
    const skillCategories = Object.values(skills).filter(
        (category): category is SkillsType[keyof SkillsType] =>
            category && typeof category === 'object' && 'title' in category
    );

    return (
        <section id="skills" className="container py-20" style={{ background: 'rgba(15, 23, 42, 0.3)' }}>
            <motion.div
                initial={{ opacity: 0, y: 20 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.6 }}
            >
                <h2 className="section-title">
                    Technical <span className="text-accent">Skills</span>
                </h2>
                <p style={{
                    textAlign: 'center',
                    maxWidth: '700px',
                    margin: '0 auto 60px',
                    color: 'var(--ink-light)'
                }}>
                    Comprehensive technical skill set across frameworks, languages, databases,
                    infrastructure, and AI tools
                </p>
            </motion.div>

            <motion.div
                initial="hidden"
                whileInView="visible"
                viewport={{ once: true }}
                variants={containerVariants}
                className="skills-grid"
            >
                {skillCategories.map((category, index) => (
                    <motion.div
                        key={index}
                        variants={itemVariants}
                        className="skill-category-card"
                    >
                        <div className="skill-category-header">
                            <div
                                className="skill-category-icon"
                                style={{
                                    background: `${category.color}20`,
                                    color: category.color
                                }}
                            >
                                <span style={{ fontSize: '2rem' }}>{category.icon}</span>
                            </div>
                            <h3
                                className="skill-category-title"
                                style={{ color: category.color }}
                            >
                                {category.title}
                            </h3>
                        </div>

                        <div className="skill-items-container">
                            {category.items.map((item, itemIndex) => (
                                <motion.div
                                    key={itemIndex}
                                    className="skill-item"
                                    whileHover={{
                                        scale: 1.05,
                                        backgroundColor: `${category.color}15`
                                    }}
                                    transition={{ duration: 0.2 }}
                                    style={{
                                        borderColor: `${category.color}30`
                                    }}
                                >
                                    <span className="skill-item-text">{item}</span>
                                    <div
                                        className="skill-item-dot"
                                        style={{ background: category.color }}
                                    ></div>
                                </motion.div>
                            ))}
                        </div>
                    </motion.div>
                ))}
            </motion.div>
        </section>
    );
};

export default Skills;
