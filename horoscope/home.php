<?php
require_once 'database/connect.php';
include 'includes/header.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$zodiac_sign = $_SESSION['zodiac_sign'];

// Horoscope data for each sign
$horoscopes = [
    'Aries' => [
        'emoji' => '♈',
        'color' => '#FF6B6B',
        'prediction' => 'Today brings dynamic energy and new opportunities. Your leadership qualities will shine, and others will look to you for guidance. A financial opportunity may present itself.',
        'lucky_number' => '7',
        'lucky_color' => 'Red'
    ],
    'Taurus' => [
        'emoji' => '♉',
        'color' => '#4ECDC4',
        'prediction' => 'Stability and comfort are your themes today. Focus on practical matters and enjoy the simple pleasures. A creative project may bring unexpected satisfaction.',
        'lucky_number' => '3',
        'lucky_color' => 'Green'
    ],
    'Gemini' => [
        'emoji' => '♊',
        'color' => '#FFE66D',
        'prediction' => 'Communication flows easily today. Your wit and charm will open doors. Expect interesting conversations and possibly a surprising message from someone from your past.',
        'lucky_number' => '5',
        'lucky_color' => 'Yellow'
    ],
    'Cancer' => [
        'emoji' => '♋',
        'color' => '#A8DADC',
        'prediction' => 'Emotional depth and intuition guide you today. Trust your feelings. Family matters take priority, and nurturing relationships will bring you joy and fulfillment.',
        'lucky_number' => '2',
        'lucky_color' => 'Silver'
    ],
    'Leo' => [
        'emoji' => '♌',
        'color' => '#F4A259',
        'prediction' => 'Your natural charisma is at its peak. Creative endeavors flourish, and recognition comes your way. Someone special may express their admiration for you today.',
        'lucky_number' => '1',
        'lucky_color' => 'Gold'
    ],
    'Virgo' => [
        'emoji' => '♍',
        'color' => '#A3B18A',
        'prediction' => 'Attention to detail serves you well. Organization and planning lead to success. Health and wellness should be your focus. A small improvement can make a big difference.',
        'lucky_number' => '4',
        'lucky_color' => 'Navy Blue'
    ],
    'Libra' => [
        'emoji' => '♎',
        'color' => '#E5C5E0',
        'prediction' => 'Balance and harmony are within reach. Relationships flourish when you seek compromise. Beauty and aesthetics inspire you. Consider a change in your environment.',
        'lucky_number' => '6',
        'lucky_color' => 'Pink'
    ],
    'Scorpio' => [
        'emoji' => '♏',
        'color' => '#8B5A8F',
        'prediction' => 'Intense emotions and powerful insights mark your day. Your intuition is exceptionally strong. A secret may be revealed, or you discover something transformative.',
        'lucky_number' => '9',
        'lucky_color' => 'Maroon'
    ],
    'Sagittarius' => [
        'emoji' => '♐',
        'color' => '#9B59B6',
        'prediction' => 'Adventure calls! Your optimism attracts positive experiences. Learning something new excites you. Travel plans or philosophical discussions bring great satisfaction.',
        'lucky_number' => '8',
        'lucky_color' => 'Purple'
    ],
    'Capricorn' => [
        'emoji' => '♑',
        'color' => '#3D5A80',
        'prediction' => 'Ambition drives you forward. Your hard work is noticed by important people. Career matters look promising. Patience and persistence will lead to concrete achievements.',
        'lucky_number' => '10',
        'lucky_color' => 'Brown'
    ],
    'Aquarius' => [
        'emoji' => '♒',
        'color' => '#00D4FF',
        'prediction' => 'Innovation and originality set you apart. Your unique perspective inspires others. Friendship and community bring joy. Technology may play a significant role today.',
        'lucky_number' => '11',
        'lucky_color' => 'Electric Blue'
    ],
    'Pisces' => [
        'emoji' => '♓',
        'color' => '#B8A5D1',
        'prediction' => 'Dreams and imagination flow freely. Your compassion touches hearts. Artistic pursuits bring deep satisfaction. Trust your spiritual insights and let your creativity guide you.',
        'lucky_number' => '12',
        'lucky_color' => 'Sea Green'
    ]
];

$today_horoscope = $horoscopes[$zodiac_sign];
$current_date = date('l, F j, Y');
?>

<div class="horoscope-container">
    <div class="welcome-section">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>! 🌟</h1>
        <p><b>Your Birthday:</b> <?php echo date('F j, Y', strtotime($_SESSION['birth_date'])); ?></p>

        <p class="date"><?php echo $current_date; ?></p>
    </div>
    
    <div class="horoscope-card" style="border-color: <?php echo $today_horoscope['color']; ?>">
        <div class="zodiac-header" style="background: <?php echo $today_horoscope['color']; ?>">
            <span class="zodiac-emoji"><?php echo $today_horoscope['emoji']; ?></span>
            <h2><?php echo $zodiac_sign; ?></h2>
        </div>
        
        <div class="horoscope-content">
            <h3>Today's Horoscope</h3>
            <p class="prediction"><?php echo $today_horoscope['prediction']; ?></p>
            
            <div class="lucky-info">
                <div class="lucky-item">
                    <strong>🍀 Lucky Number:</strong>
                    <span><?php echo $today_horoscope['lucky_number']; ?></span>
                </div>
                <div class="lucky-item">
                    <strong>🎨 Lucky Color:</strong>
                    <span><?php echo $today_horoscope['lucky_color']; ?></span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="all-signs">
        <h3>All Zodiac Signs</h3>
        <div class="signs-grid">
            <?php foreach($horoscopes as $sign => $data): ?>
                <div class="sign-item <?php echo $sign == $zodiac_sign ? 'active' : ''; ?>" 
                     style="border-color: <?php echo $data['color']; ?>">
                    <span class="sign-emoji"><?php echo $data['emoji']; ?></span>
                    <span class="sign-name"><?php echo $sign; ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>