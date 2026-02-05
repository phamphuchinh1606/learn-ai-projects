import { motion, Variants } from 'framer-motion';
import { CoreCompetency } from '../../types/cv';

interface CoreCompetenciesProps {
    competencies: CoreCompetency[];
    containerVariants: Variants;
    itemVariants: Variants;
}

const CoreCompetencies: React.FC<CoreCompetenciesProps> = ({
    competencies,
    containerVariants,
    itemVariants
}) => {
    const getLevelColor = (level: string) => {
        switch (level.toLowerCase()) {
            case 'expert':
                return '#22c55e';
            case 'advanced':
                return '#38bdf8';
            case 'intermediate':
                return '#f59e0b';
            default:
                return '#94a3b8';
        }
    };

    return (
        <section id="core-competencies" className="container py-20">
            <motion.div
                initial={{ opacity: 0, y: 20 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.6 }}
            >
                <h2 className="section-title">
                    Core <span className="text-accent">Competencies</span>
                </h2>
                <p style={{
                    textAlign: 'center',
                    maxWidth: '700px',
                    margin: '0 auto 60px',
                    color: 'var(--ink-light)'
                }}>
                    Key strengths and expertise areas that define my professional capabilities
                    and leadership approach
                </p>
            </motion.div>

            <motion.div
                initial="hidden"
                whileInView="visible"
                viewport={{ once: true }}
                variants={containerVariants}
                className="competencies-grid"
            >
                {competencies.map((competency, index) => (
                    <motion.div
                        key={index}
                        variants={itemVariants}
                        className="competency-card"
                        style={{
                            borderColor: `${competency.color}30`
                        }}
                    >
                        <div
                            className="competency-icon"
                            style={{
                                background: `${competency.color}15`,
                                borderColor: `${competency.color}40`
                            }}
                        >
                            <span style={{ fontSize: '2.5rem' }}>{competency.icon}</span>
                        </div>

                        <div className="competency-content">
                            <div className="competency-header">
                                <h3 className="competency-title">{competency.title}</h3>
                                <span
                                    className="competency-level"
                                    style={{
                                        background: `${getLevelColor(competency.level)}20`,
                                        color: getLevelColor(competency.level),
                                        borderColor: `${getLevelColor(competency.level)}40`
                                    }}
                                >
                                    {competency.level}
                                </span>
                            </div>
                            <p className="competency-description">{competency.description}</p>
                        </div>

                        {/* Accent line at bottom */}
                        <div
                            className="competency-accent-line"
                            style={{ background: competency.color }}
                        ></div>
                    </motion.div>
                ))}
            </motion.div>
        </section>
    );
};

export default CoreCompetencies;
