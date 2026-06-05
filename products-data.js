const productsData = [
    // Medicine
    {
        id: 1,
        name: 'Amoxicillin 500mg',
        category: 'Medicine',
        price: 300.99,
        image: 'images/Amoxicillin_500mg.png',
        description: 'Antibiotic medication for bacterial infections. 30 capsules per bottle.',
        featured: true
    },
    {
        id: 2,
        name: 'Ibuprofen 400mg',
        category: 'Medicine',
        price: 530.99,
        image: 'images/Ibuprofen_400mg.png',
        description: 'Pain relief and anti-inflammatory medication. 24 tablets.'
    },
    {
        id: 3,
        name: 'Paracetamol 500mg',
        category: 'Medicine',
        price: 450.99,
        image: 'images/paracetamol_500mg.png',
        description: 'Fever reducer and pain reliever. 50 tablets per pack.'
    },
    {
        id: 4,
        name: 'Omeprazole 20mg',
        category: 'Medicine',
        price: 400.99,
        image: 'images/Omeprazole 20mg.png',
        description: 'Treats stomach acid and heartburn. 28 capsules.'
    },
    // Wellness
    {
        id: 5,
        name: 'Essential Oil Set',
        category: 'Wellness',
        price: 1100.99,
        image: 'images/Essential Oil Set.jpg',
        description: 'Aromatherapy essential oils for relaxation. Set of 6 oils.',
        featured: true
    },
    {
        id: 6,
        name: 'Yoga Mat',
        category: 'Wellness',
        price: 250.75,
        image: 'images/Yoga Mat.jpg',
        description: 'Non-slip yoga mat for exercise and meditation. 6mm thick.'
    },
    {
        id: 7,
        name: 'Meditation Cushion',
        category: 'Wellness',
        price: 320.99,
        image: 'images/Meditation Cushion.jpg',
        description: 'Comfortable meditation cushion for mindfulness practice.'
    },
    {
        id: 8,
        name: 'Herbal Tea Collection',
        category: 'Wellness',
        price: 400.99,
        image: 'images/Herbal Tea Collection.jpg',
        description: 'Organic herbal tea collection. 20 tea bags assorted flavors.'
    },
    // Diagnostics
    {
        id: 9,
        name: 'Blood Pressure Monitor',
        category: 'Diagnostics',
        price: 3700.90,
        image: 'images/Blood Pressure Monitor.jpg',
        description: 'Digital blood pressure monitoring device with large display.',
        featured: true
    },
    {
        id: 10,
        name: 'Digital Thermometer',
        category: 'Diagnostics',
        price: 420.75,
        image: 'images/dt.jpg',
        description: 'Fast and accurate digital thermometer. 10-second reading.'
    },
    {
        id: 11,
        name: 'Pulse Oximeter',
        category: 'Diagnostics',
        price: 1500.00,
        image: 'images/lo.jpg',
        description: 'Fingertip pulse oximeter for oxygen saturation monitoring.'
    },
    {
        id: 12,
        name: 'Blood Glucose Monitor Kit',
        category: 'Diagnostics',
        price: 5250.99,
        image: 'images/gmk.jpg',
        description: 'Complete blood glucose monitoring kit with 50 test strips.'
    },
    // Supplements
    {
        id: 13,
        name: 'Vitamin D3 1000 IU',
        category: 'Supplements',
        price: 800.99,
        image: 'images/d3.jpg',
        description: 'Daily vitamin D supplement for bone health. 120 softgels.',
        featured: true
    },
    {
        id: 14,
        name: 'Omega-3 Fish Oil',
        category: 'Supplements',
        price: 577.99,
        image: 'images/omeg.jpg',
        description: 'Heart health supplement with EPA and DHA. 180 capsules.'
    },
    {
        id: 15,
        name: 'Multivitamin Complex',
        category: 'Supplements',
        price: 420.99,
        image: 'images/pop.jpg',
        description: 'Complete daily multivitamin with minerals. 90 tablets.'
    },
    {
        id: 16,
        name: 'Protein Powder',
        category: 'Supplements',
        price: 2405.99,
        image: 'images/prp.jpg',
        description: 'Whey protein isolate for muscle recovery. 2lb container.'
    },
    {
        id: 17,
        name: 'Probiotics 10 Billion CFU',
        category: 'Supplements',
        price: 280.99,
        image: 'images/cat.jpg',
        description: 'Daily probiotic for digestive health. 60 capsules.'
    },
    {
        id: 18,
        name: 'Collagen Peptides',
        category: 'Supplements',
        price: 320.99,
        image: 'images/Organika_Salmon_Collagen-.png',
        description: 'Hydrolyzed collagen for skin and joint health. 16oz powder.'
    },
    {
        id: 19,
        name: 'Magnesium + Ashwagandha',
        category: 'Supplements',
        price: 1200.99,
        image: 'images/ash.jpg',
        description: 'Help with anxiety, stress, and insomnia. 90 vegan capsules'
    },
    {
        id: 20,
        name: 'Digestive Aid',
        category: 'Supplements',
        price: 375.25,
        image: 'images/dig.png',
        description: 'Maintains digestive and immune system health. 60 capsules'
    }
];