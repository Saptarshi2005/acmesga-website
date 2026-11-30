/**
 * ACMESGA 2K27 - Central Conference Data Store
 * International Conference on Advances in Communication, Medical Electronics & Smart Grid Automation
 * Hosted by JIS College of Engineering (Autonomous), Kalyani, West Bengal, India
 * 
 * Future conference organizers can update dates, fees, announcements, and committee members
 * directly in this configuration file without touching page markup.
 */

const CONFERENCE_DATA = {
  meta: {
    officialName: "International Conference on Advances in Communication, Medical Electronics & Smart Grid Automation",
    shortName: "ACMESGA 2K27",
    edition: "3rd Edition (2027)",
    workingNickname: "ACMEmega 2K27",
    theme: "AI-Driven Interdisciplinary Innovations for Sustainable Engineering, Healthcare & Resilient Infrastructure",
    dates: "April 23 – 24, 2027",
    startDate: "2027-04-23T09:00:00+05:30",
    endDate: "2027-04-24T18:00:00+05:30",
    venueName: "JIS College of Engineering Campus",
    venueAddress: "Block A, Phase III, Kalyani, Nadia, West Bengal, PIN - 741235, India",
    institution: "JIS College of Engineering (Autonomous)",
    parentGroup: "JIS Group Educational Initiatives",
    accreditation: "NAAC 'A' Accredited | Autonomous Institution | NIRF Innovation Ranked | Approved by AICTE | Affiliated to MAKAUT",
    mode: "Hybrid Mode (In-Person at Kalyani & Virtual)",
    proceedingsSeries: "Advances in Engineering Research",
    proceedingsPublisher: "Atlantis Press, part of Springer Nature",
    organizingDepartments: [
      "Department of Electronics & Communication Engineering (ECE)",
      "Department of Electrical Engineering (EE)",
      "Department of Biomedical Engineering (BME)"
    ],
    submissionPortalName: "Microsoft CMT Portal (ACMESGA-2027)",
    submissionPortalUrl: "https://cmt3.research.microsoft.com/User/Login?ReturnUrl=%2FACMESGA2027%2FSubmission%2FIndex",
    cmtTrackId: "ACMESGA2027",
    officialWebsiteUrl: "https://www.jiscollege.ac.in/ACMESGA-2027/",
    contactEmail: "acmesga@jiscollege.ac.in",
    reviewerEmail: "acmesga@jiscollege.ac.in",
    phonePrimary: "+91 33 2582 2865",
    phoneEmergency: "+91 94320 11482"
  },

  callForReviewers: {
    title: "Call for Reviewers",
    description: "Experts from academia, industry, and research organizations are invited to express interest in reviewing manuscripts for ACMESGA 2027.",
    email: "acmesga@jiscollege.ac.in",
    contactText: "For reviewer enquiries, contact: acmesga@jiscollege.ac.in"
  },

  announcements: [
    {
      id: "ann-01",
      date: "October 15, 2026",
      title: "Call for Papers for ACMESGA 2K27 is officially Open",
      badge: "Active",
      type: "primary",
      content: "Prospective authors are invited to submit original research papers across all 5 conference tracks via the Microsoft CMT portal by January 31, 2027."
    },
    {
      id: "ann-02",
      date: "November 01, 2026",
      title: "Proceedings in Advances in Engineering Research (Atlantis Press / Springer Nature)",
      badge: "Official",
      type: "info",
      content: "Accepted and presented papers will be submitted for consideration by Atlantis Press, part of Springer Nature, to be published in Advances in Engineering Research, subject to the publisher's scope and quality requirements."
    },
    {
      id: "ann-03",
      date: "November 10, 2026",
      title: "Hybrid Presentation Option for International & Remote Authors",
      badge: "Confirmed",
      type: "success",
      content: "The conference will be held in hybrid mode at JIS College of Engineering, Kalyani. Both physical on-campus and virtual interactive presentations are supported."
    },
    {
      id: "ann-04",
      date: "November 25, 2026",
      title: "Call for Reviewers — Technical Program Committee",
      badge: "Invited",
      type: "primary",
      content: "Experts from academia, industry, and research organizations are invited to express interest in reviewing. Contact: acmesga@jiscollege.ac.in."
    }
  ],

  importantDates: [
    {
      milestone: "Call for Papers Announcement",
      dateString: "October 01, 2026",
      isoDate: "2026-10-01",
      status: "completed",
      statusLabel: "Completed",
      description: "Initial announcement and track definitions released."
    },
    {
      milestone: "Full Paper Submission Deadline",
      dateString: "January 31, 2027",
      isoDate: "2027-01-31",
      status: "active",
      statusLabel: "Open for Submissions",
      description: "Final deadline for submission of complete manuscripts via Microsoft CMT."
    },
    {
      milestone: "Peer Review Notification of Acceptance",
      dateString: "February 15, 2027",
      isoDate: "2027-02-15",
      status: "upcoming",
      statusLabel: "Scheduled",
      description: "Formal decision notification and peer-review feedback sent to corresponding authors."
    },
    {
      milestone: "Camera-Ready Manuscript Submission",
      dateString: "March 15, 2027",
      isoDate: "2027-03-15",
      status: "upcoming",
      statusLabel: "Scheduled",
      description: "Final revision submission incorporating reviewer comments and copyright forms."
    },
    {
      milestone: "Early Bird Author Registration Deadline",
      dateString: "March 15, 2027",
      isoDate: "2027-03-15",
      status: "upcoming",
      statusLabel: "Scheduled",
      description: "Discounted fee registration deadline for accepted paper authors."
    },
    {
      milestone: "Regular Registration & Delegate Closing",
      dateString: "March 31, 2027",
      isoDate: "2027-03-31",
      status: "upcoming",
      statusLabel: "Scheduled",
      description: "Mandatory registration cutoff for inclusion in conference schedule and proceedings."
    },
    {
      milestone: "Conference Days (ACMESGA 2K27)",
      dateString: "April 23 – 24, 2027",
      isoDate: "2027-04-23",
      status: "confirmed",
      statusLabel: "Confirmed Date",
      description: "Inauguration, Keynotes, Technical Parallel Sessions, Industry Panels, and Valedictory Gala."
    }
  ],

  tracks: [
    {
      id: "track-1",
      number: "01",
      name: "Device, Communication & Sensor Networks",
      leadDepartment: "Electronics & Communication Engineering (ECE)",
      shortDesc: "Next-generation 5G/6G wireless networks, IoT architectures, antenna designs, and pervasive sensor systems.",
      topics: [
        "5G, Beyond 5G & 6G Wireless Telecommunications",
        "Internet of Things (IoT) Architectures & Cyber-Physical Systems",
        "Wireless Sensor Networks (WSN) & Cognitive Radios",
        "Antenna Design, RF Engineering, MIMO & Microwave Devices",
        "Satellite Communications, Optical Networks & Space Technology",
        "Smart City Infrastructure & Intelligent Transportation (V2X)",
        "Ultra-Reliable Low-Latency Communication (URLLC)"
      ]
    },
    {
      id: "track-2",
      number: "02",
      name: "Energy Engineering & Autonomous System",
      leadDepartment: "Electrical Engineering (EE)",
      shortDesc: "Smart grid infrastructure, renewable energy integration, power electronic controllers, robotics, and autonomous vehicles.",
      topics: [
        "Smart Grid Automation, Microgrids & Wide-Area Monitoring",
        "Renewable Energy Systems (Solar, Wind, Hybrid Integration)",
        "Power Electronics, Converters & Electric Vehicle (EV) Powertrains",
        "Energy Storage Systems, Battery Management & Grid Stability",
        "Robotics, Unmanned Aerial Vehicles (UAVs) & Drones",
        "Industrial Automation, SCADA & Cyber-Security of Power Grids",
        "Predictive Maintenance & AI for High-Voltage Equipment"
      ]
    },
    {
      id: "track-3",
      number: "03",
      name: "Signal Processing & Medical Electronics",
      leadDepartment: "Biomedical Engineering (BME)",
      shortDesc: "Biomedical instrumentation, physiological signal processing, medical image reconstruction, wearable health telemetry, and neural interfaces.",
      topics: [
        "Biomedical Signal Processing (ECG, EEG, EMG, PPG)",
        "Medical Imaging (MRI, CT, Ultrasound) & Deep Reconstruction",
        "Health Informatics, Telemedicine & Remote Patient Monitoring",
        "Wearable Medical Sensors & Bio-MEMS Devices",
        "Neural Engineering, Brain-Computer Interfaces (BCI) & Prosthetics",
        "Point-of-Care Diagnostic Devices & Biosensors",
        "Rehabilitation Robotics & Assistive Healthcare Technologies"
      ]
    },
    {
      id: "track-4",
      number: "04",
      name: "AI & ML & Mathematical Models",
      leadDepartment: "ECE & CSE Collaborative",
      shortDesc: "Foundational and applied artificial intelligence, deep learning architectures, generative models, and mathematical computational frameworks.",
      topics: [
        "Deep Learning Architectures and Transformer Models",
        "Natural Language Processing (NLP) & Multimodal AI",
        "Computer Vision, Pattern Recognition & Biometrics",
        "Explainable AI (XAI) & Ethical Machine Intelligence",
        "AI in Healthcare Diagnostics & Clinical Prognosis",
        "Quantum Computing, Algorithms & Mathematical Optimizations",
        "Edge AI & Lightweight Neural Models for Embedded Hardware"
      ]
    },
    {
      id: "track-5",
      number: "05",
      name: "Recent Trends in Science and Technology",
      leadDepartment: "Interdisciplinary Sciences & IT",
      shortDesc: "Cross-cutting technological frontiers including cybersecurity, distributed ledger systems, advanced nanostructured materials, and quantum systems.",
      topics: [
        "Cybersecurity, Cryptography & Network Defense Mechanisms",
        "Blockchain Technologies, Decentralized Finance & Smart Contracts",
        "Nanotechnology, 2D Materials & Semiconductor Fabrication",
        "Augmented Reality (AR), Virtual Reality (VR) & Digital Twins",
        "Sustainable Green Technologies & Circular Economy Informatics",
        "Data Science, Big Data Analytics & Cloud Infrastructure",
        "Space Science, Atmospheric Telemetry & Computational Physics"
      ]
    }
  ],

  fees: {
    currency: "INR",
    domestic: [
      {
        category: "Faculty & Academicians",
        inr: "₹8,000",
        usd: "$120",
        note: "Per accepted paper (covers 1 author presentation & conference kit)"
      },
      {
        category: "Research Scholars & Students",
        inr: "₹7,000",
        usd: "$100",
        note: "Valid student ID card required at registration"
      },
      {
        category: "Industry Professionals",
        inr: "₹10,000",
        usd: "$150",
        note: "Includes access to all technical & industry networking tracks"
      },
      {
        category: "Attendee / Listener (Non-Author)",
        inr: "₹2,500",
        usd: "$50",
        note: "Access to all sessions, keynote lectures & lunch"
      }
    ],
    international: [
      {
        category: "Foreign Authors (All Categories)",
        inr: "Equivalent",
        usd: "$100",
        note: "Virtual oral presentation option available"
      },
      {
        category: "Foreign Student Authors",
        inr: "Equivalent",
        usd: "$80",
        note: "Proof of university enrollment required"
      },
      {
        category: "Foreign Attendees (Non-Author)",
        inr: "Equivalent",
        usd: "$50",
        note: "Full virtual or physical attendance pass"
      }
    ],
    bankDetails: {
      accountName: "JIS College of Engineering",
      bankName: "Punjab National Bank",
      accountNumber: "6619000100037177",
      ifscCode: "PUNB0661900",
      micrCode: "700024087",
      branch: "Kanchrapara, Nadia, West Bengal",
      swiftCode: "PUNBINBBXXX (For International Wire)",
      statusNotice: "Official bank details confirmed from college administration. Online payment gateway integration is currently undergoing annual portal security review; bank transfer receipts should be uploaded via the official conference registration form."
    }
  },

  committee: {
    chiefPatron: {
      name: "Sardar Taranjit Singh",
      role: "Chief Patron",
      designation: "Managing Director, JIS Group Educational Initiatives",
      affiliation: "JIS Group, Kolkata, India",
      image: "assets/images/patron-taranjit.svg"
    },
    patrons: [
      { name: "Sardar Haranjit Singh", designation: "Patron, JIS Group" },
      { name: "Sardar Amrik Singh", designation: "Patron, JIS Group" },
      { name: "Mr. Simarpreet Singh", designation: "Director, JIS Group" },
      { name: "Ms. Manpreet Kaur", designation: "Patron, JIS Group" },
      { name: "Ms. Jaspreet Kaur", designation: "Patron, JIS Group" },
      { name: "Mr. Harjot Singh", designation: "Director, JIS Group" },
      { name: "Mr. Amanjot Singh", designation: "Director, JIS Group" },
      { name: "Mr. Anmol Singh Narula", designation: "Director, JIS Group" }
    ],
    generalChair: {
      name: "Prof. (Dr.) Partha Sarkar",
      role: "General Chair & Principal",
      designation: "Principal, JIS College of Engineering",
      affiliation: "JIS College of Engineering, Kalyani, West Bengal",
      message: "It is an immense privilege to welcome researchers, innovators, and practitioners from around the globe to the 3rd International Conference on Advances in Communication, Medical Electronics & Smart Grid Automation (ACMESGA 2K27). JIS College of Engineering has consistently championed pioneering interdisciplinary research, bridging academia with industrial progress. We look forward to your impactful contributions."
    },
    conveners: [
      {
        name: "Dr. Moumita Pal",
        role: "Convener",
        designation: "Associate Professor & Head of the Department",
        department: "Department of Electronics & Communication Engineering",
        affiliation: "JIS College of Engineering",
        email: "head_ece@jisgroup.org"
      },
      {
        name: "Dr. Alok Kumar Shrivastav",
        role: "Co-Convener",
        designation: "Associate Professor & Head of the Department",
        department: "Department of Electrical Engineering",
        affiliation: "JIS College of Engineering",
        email: "head_ee@jiscollege.ac.in"
      },
      {
        name: "Dr. Karabi Ganguly",
        role: "Co-Convener",
        designation: "Associate Professor & Head of the Department",
        department: "Department of Biomedical Engineering",
        affiliation: "JIS College of Engineering",
        email: "head_bme@jisgroup.org"
      }
    ],
    internationalAdvisory: [
      { name: "Prof. Dr. Christian Rehtanz", affiliation: "TU Dortmund University, Germany", area: "Energy & Smart Grids" },
      { name: "Prof. Dr. David Infield", affiliation: "University of Strathclyde, Glasgow, UK", area: "Renewable Energy Integration" },
      { name: "Prof. Dr. Gabriele Grandi", affiliation: "University of Bologna, Italy", area: "Power Electronics & Conversion" },
      { name: "Prof. Dr. Stig Munk-Nielsen", affiliation: "Aalborg University, Denmark", area: "Semiconductor Power Systems" },
      { name: "Prof. Dr. Wang Lipo", affiliation: "Nanyang Technological University (NTU), Singapore", area: "Neural Networks & AI" },
      { name: "Prof. Dr. Sekhar Bhattacharya", affiliation: "KAUST, Saudi Arabia", area: "Advanced Nanodevices" },
      { name: "Prof. Dr. Barbara Montanari", affiliation: "STFC Daresbury Laboratory, UK", area: "Computational Materials" },
      { name: "Prof. Dr. Joseph Olorunfemiojo", affiliation: "Tennessee Technological University, USA", area: "Sensors & Controls" },
      { name: "Prof. Dr. Marta Zurek-Mortka", affiliation: "Lukasiewicz Research Network, Poland", area: "Industrial Electronics" },
      { name: "Prof. Dr. Hieu Pham Trung Nguyen", affiliation: "Texas Tech University, USA", area: "Optoelectronics & Nanotech" },
      { name: "Prof. Dr. Tarik A. Rashid", affiliation: "University of Kurdistan-Hewler, Iraq", area: "Applied Computing" }
    ],
    nationalAdvisoryAcademics: [
      { name: "Prof. (Dr.) Partha Sarathi Mallick", affiliation: "Pro Vice-Chancellor, VIT Vellore", role: "Microelectronics" },
      { name: "Prof. (Dr.) P. K. Sadhu", affiliation: "IIT (ISM) Dhanbad", role: "Power Systems & Energy" },
      { name: "Prof. (Dr.) Arockia Rajan A", affiliation: "IIT Madras", role: "Smart Materials & Actuators" },
      { name: "Prof. (Dr.) Soumya Ranjan Mohanty", affiliation: "IIT BHU Varanasi", role: "Power Engineering & Microgrids" },
      { name: "Prof. (Dr.) Kailash Chandra Ray", affiliation: "IIT Patna", role: "VLSI & Embedded Systems" },
      { name: "Prof. (Dr.) Kaushik Nayak", affiliation: "IIT Hyderabad", role: "Semiconductor Devices" },
      { name: "Prof. (Dr.) Priyadarsi De", affiliation: "IISER Kolkata", role: "Polymer Chemistry & Biomaterials" },
      { name: "Prof. (Dr.) Kaushik Ganguly", affiliation: "Jadavpur University", role: "Biomedical Instrumentation" },
      { name: "Prof. (Dr.) Subhasis Bhaumik", affiliation: "IIEST Shibpur", role: "Mechatronics & Robotics" },
      { name: "Prof. (Dr.) Angsuman Sarkar", affiliation: "KGEC Kalyani", role: "Nanotechnology & VLSI" },
      { name: "Prof. (Dr.) Debashis Chatterjee", affiliation: "Jadavpur University", role: "Electrical Power Engineering" }
    ],
    nationalAdvisoryIndustry: [
      { name: "Dr. Debobrata Nayak", affiliation: "Director Cyber Security, PwC India", role: "Cybersecurity & Governance" },
      { name: "Mr. Saikat Roy", affiliation: "Tata Consultancy Services (TCS)", role: "Enterprise Architect" },
      { name: "Mr. Manjit Nayak", affiliation: "Director, STPI Kolkata", role: "Tech Ecosystem & Incubation" },
      { name: "Dr. Soumya Ghosh", affiliation: "Lead Scientist, GE Global Research", role: "Smart Energy & Grid Systems" },
      { name: "Mr. Subarna Kanti Das", affiliation: "ITC Limited", role: "Automation & Digital Transformation" },
      { name: "Dr. Soumitra Mukhapadhhay", affiliation: "GE Healthcare", role: "Medical Imaging Instrumentation" }
    ]
  },

  speakers: [
    {
      id: "spk-1",
      name: "Prof. Dr. Christian Rehtanz",
      affiliation: "TU Dortmund University, Germany",
      title: "Head of the Institute of Energy Systems, Energy Efficiency and Energy Economics",
      keynoteTopic: "Resilient Smart Grid Automation in the Era of High Renewable Penetration",
      badge: "Keynote Speaker",
      image: "assets/images/speakers/speaker-rehtanz.svg",
      track: "Track 3: Energy Engineering & Autonomous Systems"
    },
    {
      id: "spk-2",
      name: "Prof. Dr. Wang Lipo",
      affiliation: "Nanyang Technological University (NTU), Singapore",
      title: "Professor, School of Electrical & Electronic Engineering",
      keynoteTopic: "Explainable Deep Learning Models for Complex Medical Electronics",
      badge: "Keynote Speaker",
      image: "assets/images/speakers/speaker-wang.svg",
      track: "Track 1 & Track 4: AI & Medical Electronics"
    },
    {
      id: "spk-3",
      name: "Prof. (Dr.) P. K. Sadhu",
      affiliation: "IIT (ISM) Dhanbad, India",
      title: "Professor, Department of Electrical Engineering",
      keynoteTopic: "Next-Generation Power Converters for Grid-Tied Electric Vehicle Ecosystems",
      badge: "Keynote Speaker",
      image: "assets/images/speakers/speaker-sadhu.svg",
      track: "Track 3: Energy Engineering"
    },
    {
      id: "spk-4",
      name: "Dr. Debobrata Nayak",
      affiliation: "PwC India",
      title: "Director & Cyber Security Leader",
      keynoteTopic: "Securing Critical Infrastructure: Cybersecurity in Sensor Networks and Smart Grids",
      badge: "Industry Keynote",
      image: "assets/images/speakers/speaker-nayak.svg",
      track: "Track 2 & Track 5: Networks & Security"
    }
  ],

  schedule: {
    day1: {
      date: "Friday, April 23, 2027",
      sessions: [
        { time: "09:00 AM – 10:00 AM", title: "Registration & Welcome Reception", location: "Central Auditorium Foyer" },
        { time: "10:00 AM – 11:15 AM", title: "Inaugural Ceremony & Presidential Address by Principal", location: "Rabindra Sabhagriha (Main Auditorium)" },
        { time: "11:15 AM – 11:30 AM", title: "Networking High Tea", location: "Exhibition Concourse" },
        { time: "11:30 AM – 12:30 PM", title: "Keynote Lecture I: Prof. Dr. Christian Rehtanz (TU Dortmund, Germany)", location: "Rabindra Sabhagriha" },
        { time: "12:30 PM – 01:30 PM", title: "Keynote Lecture II: Prof. Dr. Wang Lipo (NTU, Singapore)", location: "Rabindra Sabhagriha" },
        { time: "01:30 PM – 02:30 PM", title: "Conference Networking Luncheon", location: "JISCE Banquet Hall" },
        { time: "02:30 PM – 05:00 PM", title: "Technical Parallel Sessions: Track 1 (AI & ML) and Track 2 (5G & IoT)", location: "Seminar Halls A & B (Hybrid Mode)" },
        { time: "05:00 PM – 06:15 PM", title: "Industry Panel: Academia-Industry Convergence in Smart Grids", location: "Conference Hall 1" },
        { time: "06:30 PM – 08:30 PM", title: "Cultural Program & Conference Gala Dinner", location: "Campus Amphitheatre" }
      ]
    },
    day2: {
      date: "Saturday, April 24, 2027",
      sessions: [
        { time: "09:30 AM – 10:30 AM", title: "Keynote Lecture III: Prof. (Dr.) P. K. Sadhu (IIT ISM Dhanbad)", location: "Rabindra Sabhagriha" },
        { time: "10:30 AM – 11:30 AM", title: "Industry Keynote IV: Dr. Debobrata Nayak (Director Cyber Security, PwC)", location: "Rabindra Sabhagriha" },
        { time: "11:30 AM – 11:45 AM", title: "Morning Tea Break", location: "Exhibition Concourse" },
        { time: "11:45 AM – 01:30 PM", title: "Technical Parallel Sessions: Track 3 (Energy & Robotics) & Track 4 (Biomedical Electronics)", location: "Seminar Halls A & B" },
        { time: "01:30 PM – 02:30 PM", title: "Networking Luncheon", location: "JISCE Banquet Hall" },
        { time: "02:30 PM – 04:00 PM", title: "Interactive Poster Presentations & Track 5 (Emerging Tech)", location: "Central Innovation Corridor" },
        { time: "04:00 PM – 05:15 PM", title: "Valedictory Ceremony, Best Paper Awards & Closing Address", location: "Rabindra Sabhagriha" },
        { time: "05:15 PM – 05:45 PM", title: "High Tea & Farewell", location: "Central Auditorium Foyer" }
      ]
    }
  },

  archive: [
    {
      year: "2026",
      editionTitle: "ACMESGA 2K26 (2nd Edition)",
      dates: "April 22 – 23, 2026",
      theme: "Intelligent Systems, Medical Telemetry, and Smart Grid Infrastructures",
      stats: { papersSubmitted: "248", papersAccepted: "76", acceptanceRate: "30.6%", countries: "14" },
      proceedings: "Historical Conference Proceedings Volume",
      highlights: "Attracted over 180 delegates across India and 14 foreign institutions. Featured 6 international keynote speakers and 12 parallel technical tracks.",
      status: "Archived Volume"
    },
    {
      year: "2024",
      editionTitle: "ACMESGA 2K24 (1st Inaugural Edition)",
      dates: "April 19 – 20, 2024",
      theme: "Frontiers of Communication, Medical Devices and Grid Automation",
      stats: { papersSubmitted: "192", papersAccepted: "62", acceptanceRate: "32.2%", countries: "9" },
      proceedings: "Historical Conference Proceedings Volume",
      highlights: "Inaugural edition establishing the joint tri-departmental partnership (EE, ECE, BME) under JIS College of Engineering leadership.",
      status: "Archived Volume"
    }
  ],

  downloads: [
    {
      id: "dl-brochure",
      title: "ACMESGA 2K27 Official Conference Brochure & CFP",
      format: "PDF Document",
      size: "2.4 MB",
      filename: "assets/downloads/ACMESGA_2027_Call_For_Papers_Brochure.pdf",
      description: "Complete call for papers, list of tracks, advisory committee directory, registration tariff, and Kalyani venue guide."
    },
    {
      id: "dl-word-template",
      title: "Manuscript Formatting Template (Microsoft Word)",
      format: "DOCX Document",
      size: "480 KB",
      filename: "assets/downloads/ACMESGA_2027_Paper_Template_Word.docx",
      description: "Standard dual-column formatting template for authors preparing drafts in Microsoft Word, adhering to publisher standards."
    },
    {
      id: "dl-latex-template",
      title: "LaTeX Manuscript Template Package",
      format: "ZIP Archive",
      size: "720 KB",
      filename: "assets/downloads/ACMESGA_2027_LaTeX_Template.zip",
      description: "Complete LaTeX class files (.cls), sample manuscript (.tex), BibTeX citation guide, and compilation instructions."
    },
    {
      id: "dl-copyright-form",
      title: "Author Copyright Transfer & Consent Form",
      format: "PDF Document",
      size: "310 KB",
      filename: "assets/downloads/ACMESGA_2027_Copyright_Transfer_Form.pdf",
      description: "Mandatory author consent form required upon camera-ready paper submission prior to proceedings publication."
    }
  ]
};

// Expose globally
if (typeof window !== "undefined") {
  window.CONFERENCE_DATA = CONFERENCE_DATA;
}
