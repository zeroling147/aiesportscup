<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get an admin user to assign as author
        $adminUser = 1;
        
        if (!$adminUser) {
            // If no admin user exists, get the first user or create one
            $adminUser = User::first() ?? User::factory()->create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'is_admin' => 1
            ]);
        }

        // Blog 1: Gaming Tournament Announcement
        $this->createBlog(
            1,
            'Top 10 Gaming Tournaments to Watch in 2023',
            'gaming-tournaments-2023',
            'blog_images/tournaments.jpg',
            1,
            '<p>Esports has seen tremendous growth over the past few years, with tournaments offering multi-million dollar prize pools and attracting viewers from around the world. In this article, we\'ll look at the top 10 gaming tournaments to watch in 2023.</p>

<h2>1. The International (Dota 2)</h2>
<p>With its prize pool exceeding $40 million in recent years, The International remains the biggest esports tournament in terms of prize money. The competition showcases the best Dota 2 players from around the world.</p>

<h2>2. League of Legends World Championship</h2>
<p>Riot Games\' flagship tournament attracts millions of viewers every year. Teams from different regions battle it out for the Summoner\'s Cup and a chance to be crowned the best League of Legends team in the world.</p>

<h2>3. Fortnite World Cup</h2>
<p>After taking a hiatus, the Fortnite World Cup is back with an even bigger prize pool. The best Fortnite players will compete in both solo and duo formats.</p>

<h2>4. PUBG Global Championship</h2>
<p>The PUBG Global Championship features the top teams from around the world competing for a massive prize pool and the title of the best PUBG team globally.</p>

<h2>5. Call of Duty League Championship</h2>
<p>The culmination of the Call of Duty League season, the Championship brings together the best teams in a high-stakes tournament with millions on the line.</p>

<h2>6. Overwatch League Grand Finals</h2>
<p>The Overwatch League\'s season finale has become a staple in the esports calendar, with teams fighting for the championship title and substantial prize money.</p>

<h2>7. Valorant Champions Tour</h2>
<p>Riot Games\' newer esports venture has quickly gained popularity. The Valorant Champions Tour concludes with the Champions event, where the best teams compete for glory.</p>

<h2>8. Rainbow Six Siege Invitational</h2>
<p>Ubisoft\'s tactical shooter tournament brings intense competition with its unique gameplay mechanics and strategic depth.</p>

<h2>9. Rocket League Championship Series</h2>
<p>The fast-paced car soccer game continues to grow in popularity, and its championship series offers exciting matches and significant prize money.</p>

<h2>10. Apex Legends Global Series</h2>
<p>The battle royale title from Respawn Entertainment has established itself in the competitive scene with its Global Series tournaments.</p>

<p>These tournaments offer not just prize money for the competitors but also entertainment for millions of viewers around the world. The production value, storylines, and level of play continue to improve year after year, making esports an increasingly attractive entertainment option.</p>',
            'gaming,tournaments,esports,dota 2,league of legends,fortnite,pubg,call of duty,overwatch,valorant,rainbow six,rocket league,apex legends'
        );

        // Blog 2: Gaming Tips and Tricks
        $this->createBlog(
            1,
            'Essential Tips for Improving Your Gaming Skills',
            'gaming-skills-improvement-tips',
            'blog_images/gaming_skills.jpg',
            1,
            '<p>Whether you\'re a casual gamer or aspiring to go competitive, improving your gaming skills is always a priority. Here are some essential tips to help you level up your gameplay across various genres.</p>

<h2>Master the Basics</h2>
<p>Before attempting advanced techniques, ensure you have a solid grasp of the fundamentals:</p>
<ul>
  <li>Learn all the controls and keybindings</li>
  <li>Understand the game\'s core mechanics</li>
  <li>Complete any available tutorials</li>
  <li>Practice against AI or in beginner lobbies</li>
</ul>

<h2>Optimize Your Setup</h2>
<p>Your gaming environment can significantly impact your performance:</p>
<ul>
  <li>Invest in a responsive mouse and keyboard (for PC gaming)</li>
  <li>Use a monitor with low input lag and high refresh rate</li>
  <li>Ensure your internet connection is stable</li>
  <li>Configure your settings for performance rather than visuals</li>
  <li>Use comfortable headphones for better audio awareness</li>
</ul>

<h2>Study the Pros</h2>
<p>Learning from experienced players can accelerate your improvement:</p>
<ul>
  <li>Watch professional tournaments</li>
  <li>Follow streaming channels of skilled players</li>
  <li>Study gameplay analysis videos</li>
  <li>Join communities dedicated to your game</li>
</ul>

<h2>Consistent Practice</h2>
<p>Like any skill, gaming improves with deliberate practice:</p>
<ul>
  <li>Set aside regular time for focused practice</li>
  <li>Use training modes to work on specific skills</li>
  <li>Identify and address your weaknesses</li>
  <li>Track your progress over time</li>
</ul>

<h2>Mindset Matters</h2>
<p>Your mental approach to gaming can be as important as your technical skills:</p>
<ul>
  <li>Stay positive, even after losses</li>
  <li>Learn from mistakes instead of getting frustrated</li>
  <li>Take breaks to prevent burnout</li>
  <li>Stay hydrated and maintain good posture</li>
  <li>Focus on improvement rather than just winning</li>
</ul>

<h2>Game-Specific Knowledge</h2>
<p>Each game has unique elements that require specific knowledge:</p>
<ul>
  <li>For MOBAs: Master a small pool of characters before expanding</li>
  <li>For FPS games: Learn map layouts and common angles</li>
  <li>For Battle Royales: Understand positioning and rotation strategies</li>
  <li>For Fighting games: Practice combos and frame timing</li>
</ul>

<p>Remember that improvement takes time, and everyone progresses at different rates. Be patient with yourself, focus on incremental gains, and most importantly, make sure you\'re still having fun!</p>',
            'gaming,skills,improvement,tips,practice,esports,competitive gaming,fps,moba,battle royale'
        );

        // Blog 3: Game Review
        $this->createBlog(
            1,
            'Review: Starfield - Bethesda\'s New Space Epic',
            'starfield-review-bethesda-space-epic',
            'blog_images/starfield.jpg',
            1,
            '<p>Bethesda Game Studios has finally launched their highly anticipated space RPG, Starfield. After spending over 50 hours exploring its vast universe, here\'s our comprehensive review of this ambitious title.</p>

<h2>A New Frontier</h2>
<p>Starfield represents Bethesda\'s first new IP in 25 years, following the success of franchises like The Elder Scrolls and Fallout. Set in the year 2330, players take on the role of a customizable character who joins Constellation, an organization of space explorers. The game offers unprecedented freedom to explore over 1000 planets across numerous star systems.</p>

<h2>Visuals and Atmosphere</h2>
<p>Bethesda has created a visually striking universe with Starfield. From bustling metropolitan cities to desolate alien landscapes, each location feels distinct and meticulously crafted. The art direction leans toward "NASA-punk," offering a grounded take on space exploration rather than fantastical sci-fi.</p>

<p>The attention to detail extends to the various spacecraft, outposts, and space stations you\'ll encounter. The game runs smoothly on current-gen hardware, with occasional frame drops during particularly intense sequences.</p>

<h2>Gameplay and Systems</h2>
<p>At its core, Starfield is an RPG with first-person shooter elements. The game offers:</p>
<ul>
  <li>Deep character customization with various backgrounds and skills</li>
  <li>FPS combat with a wide array of weapons and gadgets</li>
  <li>Spacecraft customization and space combat</li>
  <li>Base building on discovered planets</li>
  <li>Resource gathering and crafting</li>
  <li>Dialogue systems with factions and companions</li>
</ul>

<p>The combat feels more refined than Bethesda\'s previous titles, with satisfying gunplay and tactical options. The zero-gravity sequences add a fresh dimension to exploration and combat.</p>

<h2>Narrative and Quests</h2>
<p>Starfield\'s main storyline revolves around the discovery of mysterious artifacts and their connection to the universe. While the central plot is engaging, the game truly shines in its side quests and faction storylines, which often present morally complex scenarios and meaningful choices.</p>

<p>The writing is generally strong, with memorable characters and dialogue. Companion characters have their own motivations and questlines, adding depth to the world.</p>

<h2>Exploration</h2>
<p>The game\'s biggest achievement is making space exploration feel both vast and manageable. While there are indeed hundreds of planets, Bethesda has implemented systems to make discovery rewarding without becoming overwhelming:</p>
<ul>
  <li>Procedurally generated planets with handcrafted points of interest</li>
  <li>Scanning system to identify resources and locations</li>
  <li>Fast travel options between discovered locations</li>
  <li>Detailed star map with information on each celestial body</li>
</ul>

<h2>Technical Performance</h2>
<p>As with most Bethesda releases, Starfield isn\'t without technical issues. We encountered occasional bugs, including floating objects, AI pathfinding issues, and rare quest-related glitches. However, none were game-breaking, and the overall experience remained smooth.</p>

<h2>Verdict: 9/10</h2>
<p>Starfield represents Bethesda at their most ambitious, successfully translating their RPG formula to a space setting. While it doesn\'t revolutionize the genre, it refines and expands upon the studio\'s strengths, delivering an immersive universe that players can lose themselves in for hundreds of hours.</p>

<p>The combination of handcrafted content and procedural generation strikes a good balance, and the core gameplay loops remain satisfying throughout. Despite some technical issues and occasional pacing problems, Starfield stands as one of the most impressive RPGs of this generation.</p>

<p>Highly recommended for fans of Bethesda\'s previous work, sci-fi enthusiasts, and anyone looking for a deep, content-rich gaming experience.</p>',
            'starfield,bethesda,game review,rpg,space,xbox,pc gaming'
        );

        // Blog 4: Upcoming Releases
        $this->createBlog(
            1,
            'Most Anticipated Game Releases of 2023-2024',
            'anticipated-game-releases-2023-2024',
            'blog_images/upcoming_games.jpg',
            1,
            '<p>The gaming industry continues to evolve with impressive technological advancements and innovative gameplay experiences. Here\'s our list of the most anticipated game releases coming in late 2023 and early 2024.</p>

<h2>Dragon Age: Dreadwolf</h2>
<p><strong>Developer:</strong> BioWare<br>
<strong>Platforms:</strong> PS5, Xbox Series X/S, PC<br>
<strong>Expected Release:</strong> Late 2023</p>

<p>After years of waiting, fans of BioWare\'s fantasy RPG series will finally return to Thedas. Dragon Age: Dreadwolf continues the story after the events of Inquisition, with Solas (the Dreadwolf) taking center stage as the primary antagonist. BioWare promises a more focused narrative while maintaining the series\' hallmarks of companion relationships and meaningful choices.</p>

<h2>Final Fantasy VII Rebirth</h2>
<p><strong>Developer:</strong> Square Enix<br>
<strong>Platforms:</strong> PS5<br>
<strong>Expected Release:</strong> Early 2024</p>

<p>The second part of Square Enix\'s ambitious Final Fantasy VII remake project takes Cloud and his companions beyond Midgar into the wider world. Early footage shows stunning environments and expanded gameplay, with hints that the story may continue to diverge from the original in surprising ways.</p>

<h2>Fable</h2>
<p><strong>Developer:</strong> Playground Games<br>
<strong>Platforms:</strong> Xbox Series X/S, PC<br>
<strong>Expected Release:</strong> 2024</p>

<p>After the closure of Lionhead Studios, many thought the beloved Fable series was finished. Now under development by Playground Games (known for Forza Horizon), this reboot aims to capture the whimsical British humor and moral choices that defined the original games while modernizing the gameplay and expanding the world of Albion.</p>

<h2>Assassin\'s Creed: Shadows</h2>
<p><strong>Developer:</strong> Ubisoft<br>
<strong>Platforms:</strong> PS5, Xbox Series X/S, PC<br>
<strong>Expected Release:</strong> Holiday 2023</p>

<p>Taking the series to feudal Japan—a setting fans have requested for years—Assassin\'s Creed: Shadows features dual protagonists: a samurai turned assassin and a shinobi master. The game promises to blend the series\' signature stealth gameplay with samurai combat, set against the backdrop of Japan\'s Sengoku period.</p>

<h2>The Elder Scrolls VI</h2>
<p><strong>Developer:</strong> Bethesda Game Studios<br>
<strong>Platforms:</strong> Xbox Series X/S, PC<br>
<strong>Expected Release:</strong> 2024 (tentative)</p>

<p>While details remain scarce, Bethesda\'s follow-up to Skyrim is perhaps the most anticipated RPG in development. After focusing on Starfield, the studio is now turning more attention to the next chapter in the Elder Scrolls saga, which will likely feature a new region of Tamriel and modernized versions of the systems that made Skyrim a phenomenon.</p>

<h2>Silent Hill 2 Remake</h2>
<p><strong>Developer:</strong> Bloober Team<br>
<strong>Platforms:</strong> PS5, PC<br>
<strong>Expected Release:</strong> Early 2024</p>

<p>Konami has partnered with Bloober Team (Layers of Fear, The Medium) to remake the psychological horror classic. The remake promises to preserve the haunting atmosphere and psychological depth of the original while updating the graphics, controls, and certain gameplay elements for modern audiences.</p>

<h2>Avowed</h2>
<p><strong>Developer:</strong> Obsidian Entertainment<br>
<strong>Platforms:</strong> Xbox Series X/S, PC<br>
<strong>Expected Release:</strong> 2024</p>

<p>Set in the world of Eora (the same setting as Pillars of Eternity), Avowed is a first-person RPG that appears to blend elements of Skyrim with Obsidian\'s renowned writing and RPG systems. With a focus on player choice and consequence, Avowed looks to be a deep, immersive fantasy experience.</p>

<p>Other honorable mentions include Hollow Knight: Silksong, Hellblade II: Senua\'s Saga, and a new Bioshock entry rumored to be in development.</p>

<p>Which games are you most looking forward to? Let us know in the comments below!</p>',
            'upcoming games,2023,2024,dragon age,final fantasy,fable,assassins creed,elder scrolls,silent hill,avowed'
        );

        // Blog 5: Gaming Technology
        $this->createBlog(
            1,
            'How AI is Revolutionizing Game Development',
            'ai-revolutionizing-game-development',
            'blog_images/ai_gaming.jpg',
            1,
            '<p>Artificial intelligence has become an increasingly important tool in the game developer\'s toolkit. From procedural content generation to dynamic difficulty adjustment, AI is transforming how games are made and experienced. This article explores the various ways AI is revolutionizing game development.</p>

<h2>Procedural Content Generation</h2>
<p>One of the most visible applications of AI in game development is procedural content generation (PCG). This technique uses algorithms to create game elements automatically:</p>

<ul>
  <li><strong>Level Design:</strong> Games like No Man\'s Sky use AI to generate entire planets and ecosystems, creating a virtually infinite universe for players to explore.</li>
  <li><strong>Quest Generation:</strong> AI systems can create dynamic quests based on player actions and world state, as seen in games like Skyrim\'s Radiant quest system.</li>
  <li><strong>Asset Creation:</strong> AI tools can now generate textures, 3D models, and even music, reducing development time and costs.</li>
</ul>

<p>The benefit of PCG is not just saving development resources but also creating more replayability and surprise for players.</p>

<h2>Non-Player Character (NPC) Behavior</h2>
<p>AI has dramatically improved the believability and complexity of NPCs:</p>

<ul>
  <li><strong>Combat AI:</strong> Modern games feature enemies that can adapt to player strategies, coordinate with allies, and learn from past encounters.</li>
  <li><strong>Dialogue Systems:</strong> Natural language processing allows for more dynamic conversations with NPCs, moving beyond simple dialogue trees.</li>
  <li><strong>Life Simulation:</strong> Games like Red Dead Redemption 2 create the illusion of a living world by giving NPCs daily routines and responsive behavior patterns.</li>
</ul>

<h2>Player Experience Modeling</h2>
<p>AI is increasingly being used to understand and enhance the player experience:</p>

<ul>
  <li><strong>Dynamic Difficulty Adjustment:</strong> Games can automatically adjust challenge levels based on player performance, keeping engagement high without requiring manual difficulty settings.</li>
  <li><strong>Player Behavior Analysis:</strong> AI can identify player types and preferences, allowing games to adapt content to individual play styles.</li>
  <li><strong>Predictive Analytics:</strong> Developers use AI to analyze playtest data and predict how players will interact with game systems before release.</li>
</ul>

<h2>Development Assistance</h2>
<p>AI tools are streamlining the development process itself:</p>

<ul>
  <li><strong>Bug Detection:</strong> Machine learning models can identify potential bugs by analyzing code or through automated playtesting.</li>
  <li><strong>Animation Refinement:</strong> AI can enhance motion capture data or generate transitional animations, creating more fluid character movement.</li>
  <li><strong>Testing Automation:</strong> AI bots can play through games in ways that simulate human players, identifying balance issues and bugs more efficiently than manual testing alone.</li>
</ul>

<h2>Challenges and Ethical Considerations</h2>
<p>Despite its potential, AI in game development faces several challenges:</p>

<ul>
  <li><strong>Creative Control:</strong> Balancing AI generation with human creative direction remains difficult.</li>
  <li><strong>Computational Requirements:</strong> Advanced AI systems can be resource-intensive, especially for smaller studios.</li>
  <li><strong>Player Privacy:</strong> AI systems that learn from player behavior raise questions about data collection and privacy.</li>
  <li><strong>Job Displacement Concerns:</strong> As AI takes over certain aspects of game creation, there are concerns about the impact on traditional development roles.</li>
</ul>

<h2>The Future of AI in Games</h2>
<p>Looking ahead, we can expect to see:</p>

<ul>
  <li><strong>More Believable Virtual Worlds:</strong> AI will create increasingly complex simulations with emergent storytelling.</li>
  <li><strong>Personalized Gaming Experiences:</strong> Games that adapt not just difficulty but content and narrative based on individual players.</li>
  <li><strong>AI as a Creative Partner:</strong> Developers working alongside AI to co-create game content in new hybrid workflows.</li>
  <li><strong>Accessible Development:</strong> AI tools may democratize game creation, allowing smaller teams to create experiences that previously required large studios.</li>
</ul>

<p>While AI won\'t replace human creativity in game development, it is undoubtedly expanding what\'s possible and reshaping the industry in profound ways. As these technologies continue to evolve, we can look forward to games that are more responsive, diverse, and tailored to individual players than ever before.</p>',
            'ai,artificial intelligence,game development,procedural generation,npc,machine learning,technology'
        );

        // Draft Blog
        $this->createBlog(
            1,
            'The Evolution of Mobile Gaming',
            'evolution-mobile-gaming',
            'blog_images/mobile_gaming.jpg',
            0, // Draft status
            '<p>[DRAFT] This article will explore how mobile gaming has evolved from simple Snake games to complex experiences that rival console titles.</p>

<h2>The Early Days</h2>
<p>Mobile gaming began with simple pre-installed games like Snake on Nokia phones...</p>

<h2>The Smartphone Revolution</h2>
<p>The introduction of the iPhone and App Store changed everything for mobile gaming...</p>

<h2>Current Trends</h2>
<p>Today\'s mobile games incorporate advanced features including:</p>
<ul>
  <li>Cross-platform play</li>
  <li>Cloud gaming services</li>
  <li>Subscription models</li>
</ul>

<h2>The Future</h2>
<p>Looking ahead, we can expect to see more convergence between mobile and traditional gaming platforms...</p>

<p>[Note: Need to add more details and examples to each section, include statistics on market growth, and discuss monetization models in more depth.]</p>',
            'mobile gaming,smartphones,app store,gaming history,draft'
        );
    }

    /**
     * Helper method to create a blog post
     */
    private function createBlog($userId, $title, $slug, $image, $status, $descriptions, $tags)
    {
        // Check if the blog already exists to avoid duplicates
        if (Blog::where('slug', $slug)->exists()) {
            return;
        }
        
        Blog::create([
            'user_id' => $userId,
            'title' => $title,
            'slug' => $slug,
            'image' => $image,
            'status' => $status,
            'descriptions' => $descriptions,
            'tags' => $tags,
            'meta' => json_encode([
                'seo_title' => $title,
                'seo_description' => Str::limit(strip_tags($descriptions), 160),
                'seo_keywords' => $tags
            ])
        ]);
    }
} 