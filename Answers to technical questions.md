# Technical Answers & Implementation Notes

## 1. How long did you spend on the coding test? What would you add with more time?

I spent approximately 2.5–3 hours completing this assignment.

My primary focus was on delivering a clean, working implementation that met all assignment requirements, including:
- PHP + MySQL CRUD functionality
- responsive desktop and mobile layouts
- tab/accordion interactions
- synchronized slider functionality
- structured project organization and documentation

With additional time, I would further improve the solution by adding:
- authentication/authorization for the admin CRUD area
- AJAX-based CRUD interactions for smoother UX
- drag-and-drop slide sorting
- automated tests (PHPUnit / integration tests)
- stronger accessibility improvements (ARIA roles, keyboard navigation)
- image optimization and lazy loading
- more robust validation and centralized error handling
- caching/database query optimization for larger datasets

---

## 2. Production Performance Debugging Approach

If this system experienced a performance degradation in production under load, the following structured debugging methodology would be employed:

### Step 1: Slow Query & Database Profiling
- **Action**: Enable the **MySQL Slow Query Log** with a threshold of 1 second (`long_query_time = 1`).
- **Tooling**: Run `EXPLAIN` or `EXPLAIN ANALYZE` on identified slow queries to determine if the query optimizer is performing full-table scans. Ensure index usage is active (especially checking if compound indexes are properly covering the sorting columns).
- **PHP Profiling**: Integrate a lightweight profiler like **Xdebug** or APM tools (e.g., **New Relic**, **Datadog**) to measure the exact execution duration of our PDO transactions.

### Step 2: Resource Bottleneck & Server Audit
- **Memory & CPU**: Run `htop` or `vmstat` to check CPU utilization and memory page fault counts.
- **PHP-FPM Profiling**: Audit PHP-FPM's status page to check active processes and ensure `pm.max_children` is optimized to handle concurrent request spikes without queuing connections.
- **Network Latency**: Audit assets loading times in Chrome DevTools Network Tab to inspect TTFB (Time to First Byte) vs. asset delivery speed.

### Step 3: Application Log Analysis
- **PHP Logs**: Scan the PHP error logs for notices, warnings, or database timeout errors.
- **Access Logs**: Monitor Apache/Nginx access logs for scraping patterns, brute-force requests on upload paths, or high-volume API calls that require throttling.

---

## 3. Self-Description in JSON Format

```json
{
  "name": "Yuvraj",
  "role": "AI-Augmented Product Engineer",
  "background": {
    "origin": "Product Design",
    "evolution": "Transitioned from designing digital products to building them end-to-end as a full stack engineer.",
    "perspective": "Brings both design thinking and engineering execution to product development."
  },
  "expertise": {
    "product_design": [
      "User Experience Design",
      "User Interface Design",
      "Design Systems",
      "Wireframing & Prototyping",
      "Interaction Design",
      "Product Thinking",
      "Information Architecture",
      "Responsive Design"
    ],
    "frontend_engineering": [
      "HTML5",
      "CSS3",
      "JavaScript",
      "jQuery",
      "Bootstrap",
      "Responsive Web Development",
      "Frontend Architecture"
    ],
    "backend_engineering": [
      "PHP",
      "MySQL",
      "REST APIs",
      "CRUD Application Development",
      "Database Design",
      "Server-Side Validation",
      "Authentication & Authorization"
    ],
    "ai_augmented_engineering": [
      "AI-assisted development workflows",
      "Rapid prototyping with coding agents",
      "Architecture planning with AI copilots",
      "Accelerated debugging & iteration",
      "Human-in-the-loop engineering decision making"
    ]
  },
  "working_style": {
    "approach": "Think like a product designer, build like an engineer, iterate like a product team.",
    "strengths": [
      "Bridging design and engineering",
      "Rapid execution without losing product context",
      "Turning ambiguous ideas into working products",
      "Balancing speed, usability, and technical feasibility"
    ]
  },
  "principles": [
    "User experience is a product feature",
    "Clean implementation matters as much as visual polish",
    "AI is a force multiplier, not a replacement for engineering judgment",
    "Ship fast, refine intelligently"
  ],
  "interests": [
    "Product Engineering",
    "AI-native development workflows",
    "Developer tooling",
    "Human-centered software",
    "Scalable product systems"
  ],
  "debugging_style": "Start from user impact, identify system bottlenecks, validate assumptions, and optimize based on measurable evidence."
}
```

---

