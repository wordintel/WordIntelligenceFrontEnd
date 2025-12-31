<?php

namespace Database\Seeders;

use App\Models\Listing;
use App\Models\ListingPhoto;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;


class ListingSeeder extends Seeder
{
    protected array $listings = [
        [
            'title' => 'His Blood Washes White as Snow',
            'description' => "About three weeks ago, on my way home from church, I encountered a man named Abdullahi. I had just alighted from a church member's car, who had kindly dropped me off closer to a bus stop heading toward my house. As I walked towards the bus stop, Abdullahi approached me, asking for help. My first instinct was to walk past—after all, it's something we encounter often around here. But something about his appearance struck me; he genuinely looked like he needed help. Even after I walked a few steps past him, I felt a heaviness in my spirit. So I turned back and handed him some money.
As I turned to walk away, I heard a whisper in my spirit: 'The help he needs is more than money.' Instantly, Acts 3:6 came to mind, 'Silver and gold have I none; but such as I have give I thee: In the name of Jesus Christ of Nazareth rise up and walk'.
So I turned back to him the second time, but this time, I began to speak to him about Jesus. By the end of that conversation, Abdullahi had received and surrendered his life to Jesus.

As I continued my walk, I found myself reflecting deeply on the entire encounter with Abdullahi. I discovered that people in distress are usually most vulnerable (for lack of a better word) to the Gospel. But while this presents a powerful opportunity, we must approach it with great care and discernment. As not to present them with 'a better life' in a worldly or material sense. Rather, present the new life in Christ. It's not about fixing the old life; it's about receiving an entirely new one. As Scripture says, 'Therefore if any man be in Christ, he is a new creature: old things are passed away; behold, all things are become new' (2 Corinthians 5:17). So, I began to meditate on the true implication of this 'New Life'—receiving, believing, and following Jesus. I'll share on this as I prepare to conclude this series.

At the foundation of our redemption are the finished works of Jesus Christ—secured, complete, and accessible to all who are in Him. Apostle Paul wrote, 'For we which have believed do enter into rest, as he said, As I have sworn in my wrath, if they shall enter into my rest: although the works were finished from the foundation of the world' (Hebrews 4:3). It's already been established in previous doses, God's redemptive plan had long been settled, but its fulfilment would require more than the blood of bulls and goats for the remission of sin (Hebrews 9:12-13). Also, since sin and death entered the world through one man (Adam), redemption and life would likewise require the righteousness and sacrifice of one Man (Romans 5:12,17).
However, at that time, no man had the standing to be called blameless: 'As it is written, there is none righteous, no, not one' (Romans 3:10). Still, God, driven by His eternal desire to reconcile man to Himself, took on human flesh, incarnating as the Son of God. Just as Isaiah had prophesied, 'All we like sheep have gone astray; we have turned everyone to his own way; and the Lord hath laid on Him the iniquity of us all' (Isaiah 53:6). After His death, Jesus descended into the lower parts of the earth and took back the keys of dominion Adam lost (Revelation 1:18). In His resurrection, He became the firstborn from the dead, triumphing over sin, Satan and death. In doing so, He fulfilled what was written, 'That through death he might destroy him that had the power of death, that is, the devil' – Hebrews 2:14.
Now risen, ascended, and exalted, He lives forever as our Great High Priest—interceding for the saints (Hebrews 7:25), He stands as the only Mediator between God and humanity (1 Timothy 2:5).

Therefore, the most important revelation of Jesus to every lost sheep is His exclusive divine power for the remission of sin and impartation of eternal life—the very God-life which is superior to sin, death, and Satan. As prophesied, 'And she shall bring forth a son, and thou shalt call his name JESUS: for he shall save his people from their sins. Now all this was done, that it might be fulfilled which was spoken of the Lord by the prophet, saying, behold, a virgin shall be with child, and shall bring forth a son, and they shall call his name Emmanuel, which being interpreted is, God with us' (Matthew 1:21-23).
When we begin to grasp the weight of sin and the reality of death, we'll also begin to appreciate the true liberty found in Christ. At the core of our new identity in Him lies the forgiveness of sins and victory over its dominion. On the other hand, we are granted eternal life and restored to fellowship with God. Every other benefit of redemption flows from this foundation as we continue to grow in grace and the knowledge of the truth.

To be continued…",
            'city' => 'Lagos', // Using city as location/tag
            'weight' => null,
            'dimensions' => null,
            'status' => 'available',
            'category_name' => 'The Word',
            'is_featured' => true,
            'is_published' => true,
            'views_count' => 1500,
            'upvotes_count' => 45,
            'downvotes_count' => 2,
            'comments_count' => 12,
            'image_file' => 'blog1.jpg',
        ],
        [
            'title' => 'I\'ll Never Leave You',
            'description' => "God's promise to never leave nor forsake us is one of the most comforting assurances in Scripture. In a world filled with uncertainties, changing relationships, and unpredictable circumstances, this divine promise stands as an unshakable anchor for our souls. The writer of Hebrews reminds us: 'For He Himself has said, I will never leave you nor forsake you. So we may boldly say: The Lord is my helper; I will not fear. What can man do to me?' (Hebrews 13:5-6).

This promise isn't just a casual statement; it's a covenant declaration rooted in God's immutable character. When God says 'never,' He means it in the absolute sense. There's no expiration date on this promise, no fine print, no conditions that could nullify it. It's based on His faithfulness, not our performance.

Throughout Scripture, we see this promise in action. God was with Joseph in the prison, with Daniel in the lions' den, with the three Hebrew boys in the fiery furnace, and with Paul through every shipwreck and persecution. Their circumstances didn't determine God's presence; God's presence determined their circumstances.

In our modern lives, this promise remains equally relevant. Whether you're facing financial difficulties, health challenges, relationship struggles, or existential doubts, God's promise stands: 'I will never leave you.' This doesn't mean we won't face difficulties, but it means we won't face them alone.

The practical application of this truth is revolutionary. When we truly believe God is with us:
1. Fear loses its power
2. Anxiety gives way to peace
3. Loneliness is replaced by divine companionship
4. Uncertainty is met with divine guidance

To embrace this promise, we must cultivate awareness of God's presence through prayer, meditation on His Word, and conscious acknowledgment of His nearness throughout our day. As we do, we'll discover that the God who promised to never leave is indeed Emmanuel—God with us.",
            'city' => 'Faith',
            'weight' => null,
            'dimensions' => null,
            'status' => 'available',
            'category_name' => 'Faith',
            'is_featured' => false,
            'is_published' => true,
            'views_count' => 2200,
            'upvotes_count' => 67,
            'downvotes_count' => 1,
            'comments_count' => 18,
            'image_file' => 'blog2.jpg',
        ],
        [
            'title' => 'Seated Far Above',
            'description' => "Ephesians 2:6 reveals a profound spiritual reality: 'And God raised us up with Christ and seated us with Him in the heavenly realms in Christ Jesus.' This isn't a future promise but a present reality for every believer. Our position in Christ isn't something we're striving to attain; it's something we've already received.

To be 'seated' speaks of rest, authority, and completed work. In ancient times, when a king won a victory, he would sit down, signifying the battle was over. Similarly, Christ sat down at the right hand of the Father after completing His redemptive work (Hebrews 10:12), and we are seated with Him.

What does it mean to be 'far above'? Ephesians 1:21 tells us Christ is seated 'far above all rule and authority, power and dominion, and every name that is invoked.' As we're seated with Him, we share in this elevated position. This means:
- We're above circumstances, not under them
- We have authority over spiritual forces
- We operate from a place of victory, not for victory
- We see from heaven's perspective, not earth's limitations

Many Christians live beneath their privileges because they don't understand their position. They pray from a place of desperation rather than authority. They approach God as beggars rather than as seated royalty. But Scripture declares we are 'a chosen people, a royal priesthood, a holy nation, God's special possession' (1 Peter 2:9).

Practical implications of being seated far above:
1. Prayer becomes declaration, not begging
2. Spiritual warfare becomes enforcement, not struggle
3. Life's challenges become opportunities for victory, not threats
4. Our identity becomes rooted in Christ's finished work, not our performance

As we meditate on this truth and live from this position, we'll experience the overcoming life Christ purchased for us. We're not trying to get to the top; we're already there in Christ. The challenge is to believe it and live accordingly.",
            'city' => 'Identity',
            'weight' => null,
            'dimensions' => null,
            'status' => 'available',
            'category_name' => 'Your Identity',
            'is_featured' => false,
            'is_published' => true,
            'views_count' => 1800,
            'upvotes_count' => 52,
            'downvotes_count' => 3,
            'comments_count' => 15,
            'image_file' => 'blog3.jpg',
        ],
        [
            'title' => 'We Have A Vineyard To Dress',
            'description' => "Song of Solomon 1:6 says, 'They made me the keeper of the vineyards; but my own vineyard I have not kept.' This speaks powerfully to our calling and stewardship. As believers, we've been entrusted with vineyards—spheres of influence, gifts, relationships, and opportunities—that we're called to dress and keep.

A vineyard requires consistent attention. It needs pruning, watering, protection from pests, and careful harvesting. Similarly, the areas God has entrusted to us need regular attention and intentional cultivation. These vineyards include:
1. Our personal walk with God (the inner vineyard)
2. Our family relationships
3. Our workplace or ministry
4. Our community involvement
5. Our God-given talents and abilities

The danger Solomon's bride identified is common today: being so busy tending others' vineyards that we neglect our own. Ministry activities, church programs, and serving others can consume us to the point where our personal spiritual life suffers. But we cannot give what we don't have. We cannot lead others to waters we're not drinking from ourselves.

Dressing our vineyard involves:
- Daily communion with God through prayer and Word
- Regular self-examination and repentance
- Cultivating the fruit of the Spirit
- Protecting our hearts from worldly influences
- Investing in our spiritual growth

Jesus illustrated this principle in John 15: 'I am the vine; you are the branches. If you remain in me and I in you, you will bear much fruit; apart from me you can do nothing.' Our fruitfulness depends on our connection to the Vine.

Practical steps for vineyard dressing:
1. Establish daily spiritual disciplines
2. Set healthy boundaries in ministry
3. Regularly assess spiritual health
4. Invest in personal growth and development
5. Practice Sabbath rest

Remember: God is more interested in the gardener than the garden. As we tend our vineyard faithfully, we'll bear fruit that remains and brings glory to the Vinedresser.",
            'city' => 'Kingdom',
            'weight' => null,
            'dimensions' => null,
            'status' => 'available',
            'category_name' => 'The Kingdom',
            'is_featured' => false,
            'is_published' => true,
            'views_count' => 1400,
            'upvotes_count' => 38,
            'downvotes_count' => 2,
            'comments_count' => 11,
            'image_file' => 'blog4.jpg',
        ],
        [
            'title' => 'Faith is Our Delivery',
            'description' => "Hebrews 11:1 defines faith as 'the substance of things hoped for, the evidence of things not seen.' Faith isn't wishful thinking; it's spiritual substance. It's the delivery system through which God's promises become tangible realities in our lives.

Think of faith as spiritual currency. Just as money can purchase physical goods, faith accesses spiritual blessings. Ephesians 2:8 reminds us, 'For by grace you have been saved through faith, and that not of yourselves; it is the gift of God.' Salvation itself is delivered through the vehicle of faith.

Faith operates on several key principles:
1. It acts on God's Word regardless of circumstances
2. It sees the invisible and believes the impossible
3. It speaks what God says, not what circumstances show
4. It persists until the promise manifests

The heroes of faith in Hebrews 11 all had one thing in common: they acted on what God said. Noah built an ark when there was no rain. Abraham left his homeland without knowing the destination. Moses confronted Pharaoh despite being a wanted man. Their actions demonstrated their faith.

In our modern context, faith delivers:
- Healing when sickness attacks
- Provision when resources are low
- Peace when anxiety threatens
- Breakthrough when obstacles seem insurmountable
- Restoration when relationships are broken

But faith must be activated. Romans 10:17 tells us, 'Faith comes by hearing, and hearing by the word of God.' We build our faith by saturating ourselves in Scripture, meditating on God's promises, and declaring His Word over our situations.

Practical faith exercises:
1. Identify specific promises from Scripture
2. Meditate on them daily
3. Speak them aloud over your life
4. Take corresponding actions
5. Thank God in advance for the answer

Remember: Faith isn't blind; it's based on the reliability of God's character and the integrity of His Word. When we exercise faith, we're not trying to convince God to do something; we're positioning ourselves to receive what He's already provided.",
            'city' => 'Faith',
            'weight' => null,
            'dimensions' => null,
            'status' => 'available',
            'category_name' => 'Faith',
            'is_featured' => false,
            'is_published' => true,
            'views_count' => 1900,
            'upvotes_count' => 49,
            'downvotes_count' => 1,
            'comments_count' => 14,
            'image_file' => 'blog5.jpg',
        ],
        [
            'title' => 'Scoop of Love',
            'description' => "1 Corinthians 13, often called the 'Love Chapter,' gives us God's definition of love. But love isn't just a concept to understand; it's a substance to distribute. Think of love as a delicious ice cream—you don't just admire it; you scoop it out and share it!

God's love isn't measured by feelings but by actions. John 3:16 shows us this: 'For God so loved the world that He gave His only begotten Son...' Love gives. Love sacrifices. Love acts.

Practical ways to scoop out love:
1. Patience: Giving people time to grow
2. Kindness: Unexpected acts of generosity
3. Forgiveness: Releasing offenses quickly
4. Encouragement: Speaking life to weary souls
5. Service: Meeting practical needs

Love isn't always dramatic. Sometimes it's the quiet consistency of showing up, listening, and caring. It's choosing to respond with grace when treated unfairly. It's praying for those who've hurt us. It's seeing people through God's eyes rather than our judgments.

The world is starving for authentic love. They've seen performance-based acceptance, conditional affection, and temporary commitments. But God's love through us offers something different: unconditional acceptance, sacrificial affection, and eternal commitment.

As we scoop out love daily, we become conduits of God's heart to a hurting world. And in the giving, we discover that love multiplies—the more we give, the more we have to give.

Start today. Who needs your scoop of love?",
            'city' => 'Love',
            'weight' => null,
            'dimensions' => null,
            'status' => 'available',
            'category_name' => 'Love',
            'is_featured' => false,
            'is_published' => true,
            'views_count' => 1600,
            'upvotes_count' => 42,
            'downvotes_count' => 0,
            'comments_count' => 10,
            'image_file' => 'blog6.jpg',
        ],
    ];

   public function run(): void
    {
        $users = User::all();
        $categories = Category::all()->keyBy('name');

        // Ensure storage directory exists
        $targetDir = storage_path('app/public/listings');
        if (!File::exists($targetDir)) {
            File::makeDirectory($targetDir, 0777, true);
        }

        // Create storage link if it doesn't exist
        $publicStorageLink = public_path('storage');
        if (!File::exists($publicStorageLink)) {
            $this->command->info('Creating storage link...');
            File::link(storage_path('app/public'), $publicStorageLink);
        }

        // Copy blog images from public/images to storage if they exist
        for ($i = 1; $i <= 6; $i++) {
            $sourceFile = public_path("images/blog{$i}.jpg");
            $targetFile = $targetDir . "/blog{$i}.jpg";

            if (File::exists($sourceFile)) {
                if (!File::exists($targetFile)) {
                    File::copy($sourceFile, $targetFile);
                    $this->command->info("✅ Copied blog{$i}.jpg to storage");
                } else {
                    $this->command->info("ℹ️ blog{$i}.jpg already exists in storage");
                }
            } else {
                $this->command->warn("⚠️ Warning: blog{$i}.jpg not found in public/images/");

                // Create a placeholder image if it doesn't exist
                $this->createPlaceholderImage($targetFile, "Blog Image {$i}");
            }
        }

        // Verify storage link is working
        $testImage = public_path('storage/listings/blog1.jpg');
        if (!File::exists($testImage)) {
            $this->command->warn("⚠️ Storage link may not be working. Run: php artisan storage:link");
        }

        $listingIndex = 0;
        foreach ($this->listings as $listingData) {
            $listingIndex++;
            $category = $categories[$listingData['category_name']];

            $listing = Listing::create([
                'user_id' => $users->where('is_admin', true)->first()->id,
                'category_id' => $category->id,
                'title' => $listingData['title'],
                'slug' => Str::slug($listingData['title']) . '-' . Str::random(6),
                'description' => $listingData['description'],
                'city' => $listingData['city'],
                'weight' => $listingData['weight'],
                'dimensions' => $listingData['dimensions'],
                'status' => $listingData['status'],
                'is_featured' => $listingData['is_featured'],
                'is_published' => $listingData['is_published'],
                'views_count' => $listingData['views_count'],
                'upvotes_count' => $listingData['upvotes_count'],
                'downvotes_count' => $listingData['downvotes_count'],
                'comments_count' => $listingData['comments_count'],
                'published_at' => $listingData['is_published'] ? now()->subDays(rand(1, 60)) : null,
            ]);

            // Assign image based on listing index (1-6)
            $imageNumber = ($listingIndex % 6) + 1;
            $imageFile = "blog{$imageNumber}.jpg";

            ListingPhoto::create([
                'listing_id' => $listing->id,
                'path' => 'listings/' . $imageFile,
                'thumbnail_path' => 'listings/' . $imageFile,
                'order' => 0,
            ]);
        }

        $this->command->info('✅ Blog posts seeded successfully!');
        $this->command->info('📷 To fix image access issues, run: php artisan storage:link');
        $this->command->info('📷 Image URLs should be: ' . url('/storage/listings/blog1.jpg'));
    }

    /**
     * Create a placeholder image if the actual image doesn't exist
     */
    private function createPlaceholderImage($path, $text): void
    {
        // Create a simple placeholder image using GD
        if (extension_loaded('gd')) {
            $width = 800;
            $height = 600;
            $image = imagecreatetruecolor($width, $height);

            // Background color
            $bgColor = imagecolorallocate($image, 240, 240, 240);
            imagefill($image, 0, 0, $bgColor);

            // Text color
            $textColor = imagecolorallocate($image, 150, 150, 150);

            // Add text
            imagestring($image, 5, $width/2 - 50, $height/2 - 10, $text, $textColor);

            // Save image
            imagejpeg($image, $path, 80);
            imagedestroy($image);

            $this->command->info("✅ Created placeholder: {$text}");
        }
    }
}
