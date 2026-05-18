-- ============================================================
-- DelphianLogic CRUD — Seed Data
-- Run AFTER schema.sql
-- ============================================================

USE delphian_crud;

-- Tabs (matching web-view.png: Learning, Technology, Communication)
INSERT INTO `tabs` (`id`, `title`, `icon`, `sort_order`) VALUES
(1, 'Learning',      'assets/icons/learning.svg',      1),
(2, 'Technology',    'assets/icons/technology.svg',    2),
(3, 'Communication', 'assets/icons/communication.svg', 3);

-- Slides for Tab 1 — Learning
INSERT INTO `slides` (`tab_id`, `badge_text`, `title`, `description`, `cta_text`, `cta_link`, `image_path`, `sort_order`) VALUES
(1, 'DIGITAL LEARNING INFRASTRUCTURE',
   'Usability enhancement and Training for Transaction Portal for Customers',
   'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa.',
   'Learn More', '#', 'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?auto=format&fit=crop&w=800&h=800&q=80', 1),

(1, 'E-LEARNING SOLUTIONS',
   'Advanced Learning Management System for Enterprise Teams',
   'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium totam rem.',
   'Learn More', '#', 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=800&h=800&q=80', 2),

(1, 'SKILL DEVELOPMENT',
   'Customised Training Programs for Workforce Upskilling',
   'Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni.',
   'Learn More', '#', 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=800&h=800&q=80', 3);

-- Slides for Tab 2 — Technology
INSERT INTO `slides` (`tab_id`, `badge_text`, `title`, `description`, `cta_text`, `cta_link`, `image_path`, `sort_order`) VALUES
(2, 'CLOUD INFRASTRUCTURE',
   'Scalable Cloud Solutions for Modern Enterprise Workloads',
   'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor.',
   'Learn More', '#', 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=800&h=800&q=80', 1),

(2, 'CYBER SECURITY',
   'End-to-End Security Frameworks for Digital Transformation',
   'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium.',
   'Learn More', '#', 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=800&h=800&q=80', 2),

(2, 'DATA ANALYTICS',
   'Business Intelligence and Analytics Platforms at Scale',
   'Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur.',
   'Learn More', '#', 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&h=800&q=80', 3);

-- Slides for Tab 3 — Communication
INSERT INTO `slides` (`tab_id`, `badge_text`, `title`, `description`, `cta_text`, `cta_link`, `image_path`, `sort_order`) VALUES
(3, 'UNIFIED COMMUNICATIONS',
   'Integrated Communication Platforms for Distributed Teams',
   'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor.',
   'Learn More', '#', 'https://images.unsplash.com/photo-1516321497487-e288fb19713f?auto=format&fit=crop&w=800&h=800&q=80', 1),

(3, 'DIGITAL OUTREACH',
   'Multi-Channel Customer Engagement and Outreach Solutions',
   'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium.',
   'Learn More', '#', 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&h=800&q=80', 2),

(3, 'COLLABORATION TOOLS',
   'Real-Time Collaboration and Workflow Automation Tools',
   'Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur.',
   'Learn More', '#', 'https://images.unsplash.com/photo-1531538606174-0f90ff5dce83?auto=format&fit=crop&w=800&h=800&q=80', 3);
