<?php
/**
 * Stone Information Enrichment Class
 * Auto-enriches stone data with metaphysical properties, origins, and chakra information
 */

class StoneEnrichment {
    
    private $stoneDatabase;
    
    public function __construct() {
        $this->stoneDatabase = $this->initializeStoneDatabase();
    }
    
    /**
     * Get enriched information for a stone based on its name
     * 
     * @param string $stoneName The name of the stone
     * @return array Array with origin_info, metaphysical_info, and chakra_info
     */
    public function getEnrichedInfo($stoneName) {
        $stoneName = strtolower(trim($stoneName));
        
        // Search for the stone in the database
        $stoneData = $this->searchStoneDatabase($stoneName);
        
        if ($stoneData) {
            return $stoneData;
        }
        
        // If not found, return generic information
        return [
            'origin_info' => 'Origin information not available. Please research and update manually.',
            'metaphysical_info' => 'Metaphysical properties not available. Please research and update manually.',
            'chakra_info' => 'Chakra connection information not available. Please research and update manually.'
        ];
    }
    
    /**
     * Search the stone database for matching information
     */
    private function searchStoneDatabase($stoneName) {
        foreach ($this->stoneDatabase as $key => $data) {
            if (strpos($stoneName, $key) !== false || strpos($key, $stoneName) !== false) {
                return $data;
            }
        }
        return null;
    }
    
    /**
     * Initialize comprehensive stone database
     * This contains information about various sacred stones
     */
    private function initializeStoneDatabase() {
        return [
            'amethyst' => [
                'origin_info' => 'Found in Brazil, Uruguay, South Korea, Russia, India, and Africa. Forms in igneous rocks and geodes. Purple variety of quartz colored by iron and aluminum impurities.',
                'metaphysical_info' => 'Known as the "Stone of Spirituality and Contentment." Promotes inner peace, spiritual awareness, and psychic abilities. Provides protection against negative energies. Aids in meditation and enhances intuition. Helps with addiction recovery and emotional balance.',
                'chakra_info' => 'Third Eye Chakra (Ajna) and Crown Chakra (Sahasrara). Opens spiritual awareness and enhances connection to higher consciousness.'
            ],
            'rose quartz' => [
                'origin_info' => 'Found in Brazil, Madagascar, India, and South Dakota (USA). Forms in pegmatites and hydrothermal veins. Pink color comes from titanium, iron, or manganese traces.',
                'metaphysical_info' => 'The "Stone of Universal Love." Promotes unconditional love, compassion, and emotional healing. Opens the heart to give and receive love. Helps heal emotional wounds and trauma. Attracts romantic love and strengthens relationships.',
                'chakra_info' => 'Heart Chakra (Anahata). Opens the heart to all forms of love and promotes forgiveness and compassion.'
            ],
            'clear quartz' => [
                'origin_info' => 'Found worldwide, particularly in Brazil, Arkansas (USA), Madagascar, and the Alps. Pure silicon dioxide crystal. Most abundant mineral on Earth.',
                'metaphysical_info' => 'The "Master Healer" and amplifier stone. Enhances energy and intention. Clarifies thoughts and amplifies other crystals. Promotes clarity, focus, and spiritual development. Can be programmed for any purpose.',
                'chakra_info' => 'All Chakras, especially Crown Chakra (Sahasrara). Universal healing stone that works on all energy centers.'
            ],
            'citrine' => [
                'origin_info' => 'Natural citrine is rare, found in Brazil, Russia, France, and Madagascar. Most commercial citrine is heat-treated amethyst. Yellow to golden variety of quartz.',
                'metaphysical_info' => 'The "Merchant\'s Stone" and "Success Stone." Attracts wealth, prosperity, and abundance. Promotes joy, optimism, and confidence. Enhances manifestation and personal power. Never needs cleansing as it doesn\'t hold negative energy.',
                'chakra_info' => 'Solar Plexus Chakra (Manipura) and Sacral Chakra (Svadhisthana). Enhances personal power, confidence, and creativity.'
            ],
            'black tourmaline' => [
                'origin_info' => 'Found in Brazil, Africa, Pakistan, and the USA. Forms in granite and granite pegmatites. Complex borosilicate mineral with iron giving it black color.',
                'metaphysical_info' => 'Powerful protection stone. Shields against negative energies, EMF radiation, and psychic attacks. Grounds and purifies energy. Transforms negative thoughts into positive ones. Creates a protective barrier around the aura.',
                'chakra_info' => 'Root Chakra (Muladhara). Provides strong grounding and protection, connecting to Earth energy.'
            ],
            'lapis lazuli' => [
                'origin_info' => 'Found in Afghanistan (highest quality), Chile, Russia, and Pakistan. Metamorphic rock composed of lazurite, calcite, and pyrite. Used since ancient Egypt and Mesopotamia.',
                'metaphysical_info' => 'The "Stone of Wisdom and Truth." Enhances intellectual ability, memory, and wisdom. Promotes self-awareness and authentic self-expression. Aids in communication and spiritual journey. Historically used by royalty and priests.',
                'chakra_info' => 'Third Eye Chakra (Ajna) and Throat Chakra (Vishuddha). Enhances intuition, inner vision, and truthful communication.'
            ],
            'carnelian' => [
                'origin_info' => 'Found in India, Brazil, Uruguay, and Madagascar. Orange to red variety of chalcedony (microcrystalline quartz). Color comes from iron oxide impurities.',
                'metaphysical_info' => 'The "Stone of Motivation and Courage." Boosts vitality, confidence, and creativity. Enhances passion and desire. Helps overcome fears and promotes bold action. Stimulates analytical abilities and concentration.',
                'chakra_info' => 'Sacral Chakra (Svadhisthana) and Solar Plexus Chakra (Manipura). Enhances creativity, passion, and personal power.'
            ],
            'moonstone' => [
                'origin_info' => 'Found in Sri Lanka, India, Madagascar, and Myanmar. Feldspar mineral with adularescence (schiller effect). Named for its moon-like sheen.',
                'metaphysical_info' => 'The "Stone of New Beginnings." Connected to moon energy and feminine divine. Enhances intuition, emotional balance, and fertility. Promotes inner growth and strength. Aids in lucid dreaming and psychic abilities.',
                'chakra_info' => 'Sacral Chakra (Svadhisthana), Third Eye Chakra (Ajna), and Crown Chakra (Sahasrara). Balances emotions and enhances intuition.'
            ],
            'tiger eye' => [
                'origin_info' => 'Found in South Africa, Australia, India, and Brazil. Chatoyant gemstone formed from crocidolite transformed into quartz. Golden to brown color with silky luster.',
                'metaphysical_info' => 'The "Stone of Protection and Power." Provides courage, confidence, and protection. Enhances willpower and focus. Balances yin-yang energies. Helps make decisions with clarity and insight. Attracts good luck and prosperity.',
                'chakra_info' => 'Solar Plexus Chakra (Manipura) and Root Chakra (Muladhara). Grounds energy while enhancing personal power and confidence.'
            ],
            'jade' => [
                'origin_info' => 'Found in Myanmar (jadeite), China, Guatemala, and New Zealand (nephrite). Two types: jadeite and nephrite. Highly valued in Chinese culture for millennia.',
                'metaphysical_info' => 'The "Stone of Abundance and Harmony." Attracts good luck, prosperity, and friendship. Promotes wisdom, peace, and balance. Enhances longevity and health. Encourages purity and emotional release.',
                'chakra_info' => 'Heart Chakra (Anahata). Promotes love, compassion, and emotional balance.'
            ],
            'labradorite' => [
                'origin_info' => 'Found in Labrador (Canada), Madagascar, Russia, and Finland. Feldspar mineral with spectacular labradorescence (color play). Named after its discovery location.',
                'metaphysical_info' => 'The "Stone of Magic and Transformation." Awakens mystical abilities and psychic powers. Protects the aura and prevents energy leakage. Enhances intuition and synchronicity. Aids in spiritual transformation and self-discovery.',
                'chakra_info' => 'Third Eye Chakra (Ajna), Crown Chakra (Sahasrara), and Throat Chakra (Vishuddha). Opens spiritual vision and enhances psychic abilities.'
            ],
            'aventurine' => [
                'origin_info' => 'Found in India, Brazil, Russia, and Tanzania. Green variety (most common) is quartz with fuchsite inclusions. Also found in blue, red, and orange varieties.',
                'metaphysical_info' => 'The "Stone of Opportunity and Luck." Attracts prosperity, success, and good fortune. Promotes optimism, confidence, and leadership qualities. Enhances creativity and motivation. Supports heart healing and emotional tranquility.',
                'chakra_info' => 'Heart Chakra (Anahata). Promotes emotional healing, compassion, and well-being.'
            ],
            'obsidian' => [
                'origin_info' => 'Volcanic glass formed from rapidly cooled lava. Found in volcanic regions worldwide including USA, Mexico, Iceland, and Japan. Not a true crystal structure.',
                'metaphysical_info' => 'Powerful protection and grounding stone. Forms a shield against negativity and psychic attacks. Aids in truth-seeking and self-reflection. Helps release emotional blockages and trauma. Highly reflective for shadow work.',
                'chakra_info' => 'Root Chakra (Muladhara). Provides strong grounding and protection energy.'
            ],
            'selenite' => [
                'origin_info' => 'Found in Mexico, Morocco, USA, and Australia. Gypsum crystal variety named after Selene, Greek moon goddess. Forms in clay deposits and hot springs.',
                'metaphysical_info' => 'The "Stone of Mental Clarity." Cleanses and charges other crystals. Promotes peace, calm, and mental clarity. Enhances spiritual awareness and connection to higher realms. Never needs cleansing. Protects sacred spaces.',
                'chakra_info' => 'Crown Chakra (Sahasrara) and Third Eye Chakra (Ajna). Opens channels to higher consciousness and angelic realms.'
            ],
            'hematite' => [
                'origin_info' => 'Found in England, Mexico, Brazil, and Canada. Iron oxide mineral with metallic silver-gray appearance. Name comes from Greek word for blood due to red streak.',
                'metaphysical_info' => 'Powerful grounding and protective stone. Absorbs negative energy and transforms it. Enhances focus, concentration, and memory. Boosts confidence and willpower. Supports the circulatory system and blood disorders.',
                'chakra_info' => 'Root Chakra (Muladhara). Provides strong grounding and connection to Earth energy.'
            ],
            'turquoise' => [
                'origin_info' => 'Found in Iran, USA (Arizona, New Mexico), China, and Egypt. Copper aluminum phosphate mineral. Highly valued by Native Americans and ancient Egyptians.',
                'metaphysical_info' => 'The "Master Healer Stone." Provides protection, healing, and good fortune. Enhances communication, wisdom, and spiritual expansion. Promotes self-realization and creative problem-solving. Brings peace and emotional balance.',
                'chakra_info' => 'Throat Chakra (Vishuddha) and Third Eye Chakra (Ajna). Enhances communication and spiritual attunement.'
            ],
            'malachite' => [
                'origin_info' => 'Found in Congo, Zambia, Russia, and Australia. Copper carbonate mineral with distinctive green banding. Forms in copper deposits near limestone.',
                'metaphysical_info' => 'The "Stone of Transformation." Powerful for breaking unwanted patterns and old traumas. Absorbs negative energies and pollutants. Enhances intuition and insight. Protects against radiation and EMF. Use with caution - powerful energy.',
                'chakra_info' => 'Heart Chakra (Anahata) and Throat Chakra (Vishuddha). Facilitates deep emotional healing and transformation.'
            ],
            'fluorite' => [
                'origin_info' => 'Found in China, Mexico, South Africa, and Spain. Calcium fluoride mineral available in purple, green, blue, yellow, and rainbow varieties. Highly fluorescent under UV light.',
                'metaphysical_info' => 'The "Genius Stone." Enhances mental clarity, focus, and concentration. Absorbs and neutralizes negative energy and stress. Promotes quick thinking and learning. Helps organize thoughts and ideas. Different colors have specific properties.',
                'chakra_info' => 'Third Eye Chakra (Ajna) and varies by color - purple for crown, green for heart, blue for throat. Balances and stabilizes the aura.'
            ],
            'pyrite' => [
                'origin_info' => 'Found in Spain, Peru, Italy, and USA. Iron sulfide mineral known as "Fool\'s Gold." Forms cubic crystals and nodules. Name from Greek "pyr" meaning fire.',
                'metaphysical_info' => 'The "Stone of Manifestation and Wealth." Attracts abundance, prosperity, and good luck. Enhances willpower, confidence, and action. Shields from negative energy and environmental pollutants. Stimulates intellect and memory.',
                'chakra_info' => 'Solar Plexus Chakra (Manipura). Enhances personal power, manifestation, and vitality.'
            ],
            'aquamarine' => [
                'origin_info' => 'Found in Brazil, Pakistan, Madagascar, and Russia. Blue variety of beryl (same family as emerald). Name means "water of the sea" in Latin. Color from iron impurities.',
                'metaphysical_info' => 'The "Stone of Courage and Communication." Calms the mind and reduces stress. Enhances clear communication and self-expression. Protects travelers, especially at sea. Promotes tolerance and letting go. Aids in releasing old emotional patterns.',
                'chakra_info' => 'Throat Chakra (Vishuddha). Enhances clear, compassionate communication and truth-speaking.'
            ]
        ];
    }
    
    /**
     * Get list of all available stones in database
     */
    public function getAvailableStones() {
        return array_keys($this->stoneDatabase);
    }
}
