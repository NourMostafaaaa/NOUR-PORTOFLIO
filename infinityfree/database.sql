CREATE TABLE IF NOT EXISTS projects (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category VARCHAR(20) NOT NULL,
  tag VARCHAR(120) NOT NULL,
  name VARCHAR(180) NOT NULL,
  description TEXT NOT NULL,
  stack VARCHAR(255) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_published TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS messages (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL,
  message TEXT NOT NULL,
  created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO projects (category, tag, name, description, stack, sort_order) VALUES
('ERP','ERP · BUSINESS AUTOMATION','Zoho POS — T3M BYOUT','Configured a point-of-sale setup for an Egyptian café, covering its catalogue, stock, taxes, payment methods and cashier workflows.','Zoho POS · Retail Operations',1),
('AI','AI · FULL-STACK','Roadna — AI Travel Companion','Graduation project combining personalized travel recommendations, travel-buddy matching, real-time communication and identity-aware access.','React · Node.js · MongoDB · Socket.IO · Python',2),
('WEB','SMART SYSTEMS · IOT','Home Assistant Digital Twin','A smart-home and digital-twin exploration connecting Home Assistant, a virtualized environment and a local FastAPI service.','Home Assistant · VMware · FastAPI',3),
('AI','HEALTH TECH · AI','MumGuard','A thermography-based healthcare application initiative focused on translating a product concept into a usable digital solution.','AI · Product workflows',4),
('ERP','BUSINESS ANALYSIS · ERP','Dana Egypt / Alpha Hub','Business analysis and solution concepts for supply-chain, logistics, seller onboarding, warehouse operations and connected financial workflows.','Zoho CRM · Books · Inventory · Creator',5),
('ERP','EVENT TECHNOLOGY','PUA Intra-Africa 2063','Configured and supported a Zoho Backstage event platform, including its event website, registration, ticketing, agendas and attendee operations.','Zoho Backstage · Event operations',6),
('WEB','WEB · BOOKING AUTOMATION','The Cursed Hotel','Built a themed booking website and configured reservation flows, service availability and Zoho Bookings.','Zoho Sites · Zoho Bookings · CSS',7),
('ERP','ERP · GCC','Campo Marzio GCC','Supported Zoho One implementation across CRM, Inventory and Creator, including customization, Deluge investigation and data synchronization.','Zoho One · Deluge · CRM · Inventory',8),
('ERP','BUSINESS TRANSFORMATION','SahlGCC','Discovery and business analysis for a customized CRM/ERP transformation supporting business setup and customer lifecycle processes.','Zoho CRM · Business analysis',9),
('AI','MACHINE LEARNING · CV','Clothing Pattern Recognition','Developed an image-classification workflow using feature extraction, dimensionality reduction and classical supervised learning, with a simple GUI.','Python · Machine Learning · Computer Vision',10),
('AI','NLP · IMAGE PROCESSING','Image Captioning & Translation','Created an image-feature pipeline with ORB, edge detection, colour analysis and histograms, plus logic-based caption generation and Arabic translation.','Python · NLP · ORB · Tkinter',11),
('WEB','SOLUTION ARCHITECTURE · EVENTS','Pharos University Innovation & Entrepreneurship Center','Analyzed requirements and contributed to solution architecture, system workflows and technology planning.','Business analysis · Solution architecture',12);