import { motion } from 'framer-motion';
import { Mail, Phone, ArrowRight, Send } from 'lucide-react';

const ContactParams = () => {
    return (
        <section id="contact" className="container py-20 pb-32">
            <motion.div
                initial={{ opacity: 0, y: 50 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.6 }}
                className="contact-banner-enhanced"
            >
                {/* Header */}
                <div className="contact-header">
                    <motion.div
                        initial={{ scale: 0 }}
                        whileInView={{ scale: 1 }}
                        viewport={{ once: true }}
                        transition={{ delay: 0.2, type: "spring", stiffness: 200 }}
                        className="contact-icon-wrapper"
                    >
                        <Send size={40} />
                    </motion.div>
                    <h2 className="contact-title">Let's Work Together</h2>
                    <p className="contact-subtitle">
                        I'm available for freelance projects and full-time opportunities.
                        Get in touch and let's discuss how I can help your team succeed.
                    </p>
                </div>

                {/* Contact Methods */}
                <div className="contact-methods">
                    {/* Email Card */}
                    <motion.a
                        href="mailto:phamphuchinh1606@gmail.com"
                        className="contact-method-card"
                        whileHover={{ scale: 1.02, y: -4 }}
                        transition={{ duration: 0.2 }}
                    >
                        <div className="contact-method-icon" style={{ background: 'linear-gradient(135deg, #38bdf8, #0ea5e9)' }}>
                            <Mail size={28} />
                        </div>
                        <div className="contact-method-content">
                            <div className="contact-method-label">Email Me</div>
                            <div className="contact-method-value">phamphuchinh1606@gmail.com</div>
                            <div className="contact-method-action">
                                Send Email <ArrowRight size={16} />
                            </div>
                        </div>
                    </motion.a>

                    {/* Phone Card */}
                    <motion.a
                        href="tel:+84358299661"
                        className="contact-method-card"
                        whileHover={{ scale: 1.02, y: -4 }}
                        transition={{ duration: 0.2 }}
                    >
                        <div className="contact-method-icon" style={{ background: 'linear-gradient(135deg, #22c55e, #16a34a)' }}>
                            <Phone size={28} />
                        </div>
                        <div className="contact-method-content">
                            <div className="contact-method-label">Call / WhatsApp</div>
                            <div className="contact-method-value">0358 299 661</div>
                            <div className="contact-method-action">
                                Call Now <ArrowRight size={16} />
                            </div>
                        </div>
                    </motion.a>
                </div>

                {/* Quick CTA */}
                <motion.div
                    className="contact-cta"
                    initial={{ opacity: 0 }}
                    whileInView={{ opacity: 1 }}
                    viewport={{ once: true }}
                    transition={{ delay: 0.4 }}
                >
                    <p className="contact-cta-text">
                        📍 Based in Ho Chi Minh City, Vietnam • Open to Remote Work
                    </p>
                </motion.div>
            </motion.div>
        </section>
    );
};

export default ContactParams;
