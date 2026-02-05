import { motion, Variants } from 'framer-motion';
import { Layout, Server, LucideIcon } from 'lucide-react';
import { TechStack as TechStackType } from '../../types/cv';

const iconMap: Record<string, LucideIcon> = { Layout, Server };

interface TechStackProps {
    techStack: TechStackType;
    containerVariants: Variants;
    itemVariants: Variants;
}

const TechStack: React.FC<TechStackProps> = ({ techStack, containerVariants, itemVariants }) => {
    return (
        <section className="container py-20 uppercase">
            <h2 className="section-title">Bộ Công Cụ <span className="text-accent">Chuyên Dụng</span></h2>

            <motion.div
                initial="hidden"
                whileInView="visible"
                viewport={{ once: true }}
                variants={containerVariants}
                className="bento-grid"
            >
                {Object.keys(techStack).map((key, index) => {
                    const tech = techStack[key];
                    const Icon = iconMap[tech.icon] || Layout;
                    // First card spans 2 columns
                    const colSpan = index === 0 ? "col-span-2" : "";

                    return (
                        <motion.div key={key} variants={itemVariants} className={`bento-card ${colSpan}`}>
                            <div className="bento-icon" style={{ color: tech.color, background: tech.bgColor }}>
                                <Icon size={24} />
                            </div>
                            <h3 className="bento-title">{tech.title}</h3>
                            <p className="bento-desc">{tech.description}</p>
                            <div className="bento-meta">
                                {tech.tags.map(tag => (
                                    <span key={tag} className="pill">{tag}</span>
                                ))}
                            </div>
                        </motion.div>
                    );
                })}
            </motion.div>
        </section>
    );
};

export default TechStack;
