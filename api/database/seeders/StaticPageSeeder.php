<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Seeds the original static frontend page content into the `posts` table so
 * the dynamic pages can render from the database:
 *
 *   /about-us, /white-paper, /terms-conditions, /privacy-policy
 *       -> one post per page, full body HTML in description_full
 *   /faq
 *       -> one post per question, question + answer columns
 *
 * The category is resolved from `post_category` by slugified name
 * ("About Us" -> about-us), which is exactly how the public endpoint
 * GET /api/public/pages/{slug} looks it up.
 *
 * Run with:  php artisan db:seed --class=StaticPageSeeder
 * Idempotent: re-running updates the seeded rows in place.
 */
class StaticPageSeeder extends Seeder
{
    /**
     * Seed the database.
     */
    public function run(): void
    {
        $pages = [
        [
            'category' => 'About Us',
            'name'     => 'About Us',
            'slug'     => 'about-us',
            'date'     => null,
            'content'  => <<<'PAGECONTENT0'
                <!-- Intro -->
                <div class="ab-card ab-intro">
                    <h2>Who We Are</h2>
                    <p>Welcome to Ocean Trade, your premier destination for seamless trading across the world's
                        financial markets. Whether you're delving into the dynamic realm of cryptocurrencies or
                        engaging in the traditional markets of stocks, bonds, forex, commodities, and metals, Ocean
                        Trade offers a comprehensive suite of tools and opportunities tailored to meet your diverse
                        trading needs.</p>
                </div>

                <!-- Offerings -->
                <h2 class="ab-title">
                    <span class="ab-bar"></span>
                    Our Offerings
                </h2>

                <div class="ab-grid">
                    <!-- Crypto -->
                    <article class="ab-card ab-offer ab-offer--crypto">
                        <div class="ab-offer__head">
                            <span class="ab-offer__ico">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 3.2 19 6.8v5.7c0 4.2-2.9 7.4-7 8.9-4.1-1.5-7-4.7-7-8.9V6.8L12 3.2Z" />
                                    <path d="M9.5 9.8h4.2a1.8 1.8 0 0 1 0 3.6H9.5m0 0h4.6a1.8 1.8 0 0 1 0 3.6H9.5M11 8.4v1.4M11 17v1.4" />
                                </svg>
                            </span>
                            <h3>Cryptocurrency</h3>
                        </div>
                        <ul class="ab-list">
                            <li>
                                <span class="ab-list__dot ab-list__dot--gold"></span>
                                <div>
                                    <strong>Mining</strong>
                                    <p>Leverage our advanced mining infrastructure to participate in the creation of
                                        new digital currencies. Our mining solutions are designed for both individual
                                        miners and large-scale operations, ensuring efficiency and profitability.</p>
                                </div>
                            </li>
                            <li>
                                <span class="ab-list__dot ab-list__dot--teal"></span>
                                <div>
                                    <strong>Cryptocurrency Trading</strong>
                                    <p>Trade a wide variety of cryptocurrencies on our platform with real-time data
                                        and advanced charting tools. Benefit from our low-latency execution and
                                        competitive fees.</p>
                                </div>
                            </li>
                            <li>
                                <span class="ab-list__dot ab-list__dot--pink"></span>
                                <div>
                                    <strong>Pre-Sales</strong>
                                    <p>Gain early access to promising blockchain projects through our curated
                                        pre-sale participation opportunities. Stay ahead of the curve by investing in
                                        innovative technologies at their inception.</p>
                                </div>
                            </li>
                        </ul>
                    </article>

                    <!-- Traditional -->
                    <article class="ab-card ab-offer ab-offer--trad">
                        <div class="ab-offer__head">
                            <span class="ab-offer__ico">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 19V5M4 19h16" />
                                    <path d="M8 15l3.5-4 3 2.5L19 8" />
                                </svg>
                            </span>
                            <h3>Traditional Markets</h3>
                        </div>
                        <ul class="ab-list">
                            <li>
                                <span class="ab-list__dot ab-list__dot--violet"></span>
                                <div>
                                    <strong>Stocks &amp; Bonds</strong>
                                    <p>Diversify your investment portfolio with a comprehensive range of global
                                        equities and bonds. Our platform provides detailed market analysis, real-time
                                        data, and robust trading tools to help you make informed decisions.</p>
                                </div>
                            </li>
                            <li>
                                <span class="ab-list__dot ab-list__dot--teal"></span>
                                <div>
                                    <strong>Forex</strong>
                                    <p>Trade major, minor, and exotic currency pairs with tight spreads and fast
                                        execution. Utilize our advanced forex trading tools and real-time market
                                        insights to capitalize on currency fluctuations.</p>
                                </div>
                            </li>
                            <li>
                                <span class="ab-list__dot ab-list__dot--gold"></span>
                                <div>
                                    <strong>Commodities</strong>
                                    <p>Access a wide array of commodity markets, including energy, agriculture, and
                                        precious metals. Our platform offers sophisticated trading features and market
                                        data to support your commodity trading strategies.</p>
                                </div>
                            </li>
                            <li>
                                <span class="ab-list__dot ab-list__dot--pink"></span>
                                <div>
                                    <strong>Metals</strong>
                                    <p>Invest in precious metals like gold, silver, platinum, and palladium. Our
                                        platform provides secure and transparent trading conditions, enabling you to
                                        hedge against market volatility and economic uncertainty.</p>
                                </div>
                            </li>
                        </ul>
                    </article>
                </div>

                <!-- Why choose -->
                <h2 class="ab-title">
                    <span class="ab-bar"></span>
                    Why Choose Ocean Trade?
                </h2>

                <div class="ab-why">
                    <div class="ab-why__item">
                        <span class="ab-why__ico ab-why__ico--a">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="8.6" />
                                <path d="M3.6 12h16.8M12 3.4c2.2 2.4 3.4 5.3 3.4 8.6s-1.2 6.2-3.4 8.6c-2.2-2.4-3.4-5.3-3.4-8.6S9.8 5.8 12 3.4Z" />
                            </svg>
                        </span>
                        <div>
                            <h4>Global Reach</h4>
                            <p>Enjoy the convenience of accessing both crypto and traditional markets from a single
                                platform, simplifying your trading experience. Our platform is designed to cater to
                                traders and investors worldwide, offering localized support and multi-language
                                options.</p>
                        </div>
                    </div>

                    <div class="ab-why__item">
                        <span class="ab-why__ico ab-why__ico--b">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3.5 19 6.8v5.7c0 4.2-2.9 7.4-7 8.9-4.1-1.5-7-4.7-7-8.9V6.8L12 3.5Z" />
                                <path d="m9 12 2.2 2.2L15.2 10" />
                            </svg>
                        </span>
                        <div>
                            <h4>Security</h4>
                            <p>We prioritize the security of your assets and personal information. Our platform
                                employs advanced encryption, two-factor authentication, and secure storage solutions
                                to safeguard your transactions and data. Regular security audits and compliance with
                                industry standards ensure a safe trading environment.</p>
                        </div>
                    </div>

                    <div class="ab-why__item">
                        <span class="ab-why__ico ab-why__ico--c">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 5.5A1.5 1.5 0 0 1 5.5 4H11a1.5 1.5 0 0 1 1.5 1.5V20a1.2 1.2 0 0 0-1.2-1.2H5.5A1.5 1.5 0 0 1 4 17.3V5.5Z" />
                                <path d="M20 5.5A1.5 1.5 0 0 0 18.5 4H13a1.5 1.5 0 0 0-1.5 1.5V20a1.2 1.2 0 0 1 1.2-1.2h5.8a1.5 1.5 0 0 0 1.5-1.5V5.5Z" />
                            </svg>
                        </span>
                        <div>
                            <h4>Education</h4>
                            <p>Stay informed with our extensive educational resources, including tutorials, webinars,
                                and market analysis reports. Our educational content is designed to help traders of
                                all levels improve their skills and knowledge, enabling you to navigate and succeed
                                in both crypto and traditional markets.</p>
                        </div>
                    </div>

                    <div class="ab-why__item">
                        <span class="ab-why__ico ab-why__ico--d">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4.5 12a7.5 7.5 0 0 1 15 0v4.2a1.8 1.8 0 0 1-1.8 1.8h-1.5v-5.5h3.3" />
                                <path d="M4.5 12.5v3.7A1.8 1.8 0 0 0 6.3 18h1.5v-5.5H4.5" />
                                <path d="M9.5 19.5c.8.8 1.7 1.2 2.8 1.2h1.4a2 2 0 0 0 2-2" />
                            </svg>
                        </span>
                        <div>
                            <h4>24/7 Support</h4>
                            <p>Whether you're a beginner or an experienced trader, our platform offers intuitive
                                tools and comprehensive support to enhance your trading journey. Our dedicated
                                customer support team is available 24/7 to assist you with any queries or issues. We
                                also offer a range of accessibility features to ensure a seamless experience for all
                                users.</p>
                        </div>
                    </div>
                </div>

                <!-- Join CTA -->
                <div class="ab-cta">
                    <span class="ab-cta__orb"></span>
                    <h2>Join Ocean Trade Today</h2>
                    <p>Explore the limitless possibilities of trading with Ocean Trade. Whether you're interested in
                        cryptocurrencies, stocks, bonds, forex, commodities, or metals, our platform provides the
                        resources and support you need to thrive in the global financial markets. Join us today and
                        embark on a journey of growth and opportunity.</p>
                    <p class="ab-cta__tag"><a href="/dashboard/trading"><span>Start trading with Ocean Trade today.</span></a></p>
                </div>
PAGECONTENT0,
        ],
        [
            'category' => 'White Paper',
            'name'     => 'White Paper',
            'slug'     => 'white-paper',
            'date'     => null,
            'content'  => <<<'PAGECONTENT1'
                <div class="wp-layout">
                    <!-- Table of contents -->
                    <aside class="wp-card wp-toc">
                        <h2 class="wp-card__title">
                            <span class="wp-bar"></span>
                            Table of Contents
                        </h2>
                        <ol>
                            <li><a href="#introduction">Introduction</a></li>
                            <li><a href="#market-opportunity">Market Opportunity</a></li>
                            <li>
                                <a href="#overview">Ocean Coin (OCN) Overview</a>
                                <ul>
                                    <li><a href="#vision">Vision and Mission</a></li>
                                    <li><a href="#features">Key Features</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#technical">Technical Specifications</a>
                                <ul>
                                    <li><a href="#blockchain">Blockchain Technology</a></li>
                                    <li><a href="#consensus">Consensus Mechanism</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#partnerships">Partnerships and Use Cases</a>
                                <ul>
                                    <li><a href="#gaming">Gaming Industry Integration</a></li>
                                    <li><a href="#rewards">Reward Mechanisms</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#tokenomics">Tokenomics</a>
                                <ul>
                                    <li><a href="#distribution">Token Distribution</a></li>
                                    <li><a href="#presale">Pre-sale Details</a></li>
                                    <li><a href="#mining">Mining Rewards</a></li>
                                </ul>
                            </li>
                            <li><a href="#security">Security and Compliance</a></li>
                            <li><a href="#roadmap">Roadmap</a></li>
                            <li><a href="#team">Team and Advisors</a></li>
                            <li><a href="#conclusion">Conclusion</a></li>
                            <li><a href="#contact">Contact Information</a></li>
                        </ol>
                    </aside>

                    <!-- Article -->
                    <article class="wp-article">
                        <div class="wp-card">
                            <div class="wp-sec-head">
                                <span class="wp-num">1</span>
                                <h2 id="introduction">Introduction</h2>
                            </div>
                            <p>Ocean Coin (OCN) is an innovative cryptocurrency designed to revolutionize the gaming
                                industry by providing a unified, secure, and efficient digital currency for in-game
                                transactions and rewards. Developed on the Ocean Trade platform and built on the TON
                                blockchain, OCN offers unique advantages for both gamers and developers, fostering a
                                vibrant ecosystem where digital assets and gaming converge.</p>

                            <div class="wp-sec-head">
                                <span class="wp-num">2</span>
                                <h2 id="market-opportunity">Market Opportunity</h2>
                            </div>
                            <p>The gaming industry is experiencing unprecedented growth, with millions of players
                                worldwide engaging in various forms of online gaming. However, the industry faces
                                challenges related to fragmented payment systems, high transaction fees, and security
                                concerns. Ocean Coin aims to address these issues by offering a seamless, low-cost, and
                                secure digital currency specifically tailored for the gaming sector.</p>
                        </div>

                        <div class="wp-card">
                            <div class="wp-sec-head">
                                <span class="wp-num">3</span>
                                <h2 id="overview">Ocean Coin (OCN) Overview</h2>
                            </div>

                            <h3 id="vision">3.1 Vision and Mission</h3>
                            <p>Our vision is to become the leading digital currency for the global gaming industry,
                                enhancing the gaming experience by providing a versatile and user-friendly currency for
                                in-game transactions and rewards. Our mission is to create a robust and secure ecosystem
                                that supports the needs of gamers and developers alike, fostering innovation and growth.
                            </p>

                            <h3 id="features">3.2 Key Features</h3>
                            <div class="wp-features">
                                <div class="wp-feature">
                                    <span class="wp-feature__ico">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M9 3.5v5L4.5 17a2 2 0 0 0 1.8 3h11.4a2 2 0 0 0 1.8-3L15 8.5v-5" />
                                            <path d="M8 3.5h8M7 15h10" />
                                        </svg>
                                    </span>
                                    <div>
                                        <h4>Seamless Integration</h4>
                                        <p>OCN can be easily integrated into various gaming platforms, providing a
                                            unified currency for transactions and rewards.</p>
                                    </div>
                                </div>
                                <div class="wp-feature">
                                    <span class="wp-feature__ico">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="8.5" />
                                            <path d="M12 7.5v9M14.6 9.6c-.6-.8-1.5-1.2-2.6-1.2-1.4 0-2.5.8-2.5 1.9 0 2.6 5.2 1.2 5.2 3.9 0 1.2-1.2 2-2.7 2-1.2 0-2.2-.5-2.8-1.3" />
                                        </svg>
                                    </span>
                                    <div>
                                        <h4>Low Transaction Fees</h4>
                                        <p>Reduced fees compared to traditional payment methods, benefiting both
                                            gamers and developers.</p>
                                    </div>
                                </div>
                                <div class="wp-feature">
                                    <span class="wp-feature__ico">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 3.5 19 6.8v5.7c0 4.2-2.9 7.4-7 8.9-4.1-1.5-7-4.7-7-8.9V6.8L12 3.5Z" />
                                            <path d="m9 12 2.2 2.2L15.2 10" />
                                        </svg>
                                    </span>
                                    <div>
                                        <h4>Security</h4>
                                        <p>Advanced blockchain technology ensures secure transactions and protection
                                            against fraud.</p>
                                    </div>
                                </div>
                                <div class="wp-feature">
                                    <span class="wp-feature__ico">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 19V5M4 19h16" />
                                            <path d="M8 15l3.5-4 3 2.5L19 8" />
                                        </svg>
                                    </span>
                                    <div>
                                        <h4>Scalability</h4>
                                        <p>Designed to handle high transaction volumes, ensuring smooth and efficient
                                            operations even during peak times.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="wp-card">
                            <div class="wp-sec-head">
                                <span class="wp-num">4</span>
                                <h2 id="technical">Technical Specifications</h2>
                            </div>

                            <h3 id="blockchain">4.1 Blockchain Technology</h3>
                            <p>Ocean Coin is built on the TON blockchain, guaranteeing security, transparency, and
                                decentralization. Utilizing state-of-the-art technology, OCN ensures fast and reliable
                                transactions across the gaming ecosystem.</p>

                            <h3 id="consensus">4.2 Consensus Mechanism</h3>
                            <p>OCN employs a Proof-of-Work (PoW) consensus mechanism, which provides several advantages
                                including energy efficiency, security, and decentralization. This mechanism incentivizes
                                participants to validate transactions and maintain the network's integrity.</p>
                        </div>

                        <div class="wp-card">
                            <div class="wp-sec-head">
                                <span class="wp-num">5</span>
                                <h2 id="partnerships">Partnerships and Use Cases</h2>
                            </div>

                            <h3 id="gaming">5.1 Gaming Industry Integration</h3>
                            <p>We are proud to announce official partnerships with leading gaming platforms and
                                companies. Ocean Coin will serve as the official currency for these platforms, enabling
                                users to purchase in-game items, participate in exclusive events, and more.</p>

                            <h3 id="rewards">5.2 Reward Mechanisms</h3>
                            <p>Players will earn Ocean Coin as rewards for their achievements and participation in
                                various games. This incentivizes engagement and enhances the overall gaming experience,
                                creating a thriving ecosystem where gamers are rewarded for their skills and dedication.
                            </p>
                        </div>

                        <div class="wp-card">
                            <div class="wp-sec-head">
                                <span class="wp-num">6</span>
                                <h2 id="tokenomics">Tokenomics</h2>
                            </div>

                            <h3 id="distribution">6.1 Token Distribution</h3>
                            <div class="wp-total">
                                <span>Total Supply</span>
                                <strong>21,000,000,000,000 OCN</strong>
                            </div>
                            <ul class="wp-dist">
                                <li>
                                    <span class="wp-dist__dot wp-dist__dot--1"></span>
                                    <span class="wp-dist__name">Presale Allocation</span>
                                    <span class="wp-dist__pct">20%</span>
                                    <span class="wp-dist__amt">4,200,000,000,000 OCN</span>
                                </li>
                                <li>
                                    <span class="wp-dist__dot wp-dist__dot--2"></span>
                                    <span class="wp-dist__name">Mining Rewards</span>
                                    <span class="wp-dist__pct">50%</span>
                                    <span class="wp-dist__amt">10,500,000,000,000 OCN</span>
                                </li>
                                <li>
                                    <span class="wp-dist__dot wp-dist__dot--3"></span>
                                    <span class="wp-dist__name">Partnerships and Ecosystem Development</span>
                                    <span class="wp-dist__pct">15%</span>
                                    <span class="wp-dist__amt">3,150,000,000,000 OCN</span>
                                </li>
                                <li>
                                    <span class="wp-dist__dot wp-dist__dot--4"></span>
                                    <span class="wp-dist__name">Team and Advisors</span>
                                    <span class="wp-dist__pct">10%</span>
                                    <span class="wp-dist__amt">2,100,000,000,000 OCN</span>
                                </li>
                                <li>
                                    <span class="wp-dist__dot wp-dist__dot--5"></span>
                                    <span class="wp-dist__name">Reserve Fund</span>
                                    <span class="wp-dist__pct">5%</span>
                                    <span class="wp-dist__amt">1,050,000,000,000 OCN</span>
                                </li>
                            </ul>

                            <h3 id="presale">6.2 Pre-sale Details</h3>
                            <p>The pre-sale of Ocean Coin will be conducted on the Ocean Trade platform, offering early
                                investors an opportunity to acquire OCN at a favorable rate. The current pre-sale price
                                is <strong>0.00030864198 USDT</strong>. Detailed information regarding the pre-sale
                                dates, pricing, and participation requirements will be provided on our official website.
                            </p>

                            <h3 id="mining">6.3 Mining Rewards</h3>
                            <p>Ocean Coin's mining rewards are designed to incentivize network participation and ensure
                                the long-term sustainability of the ecosystem. Miners will receive OCN for validating
                                transactions and maintaining the blockchain, contributing to the network's security and
                                efficiency.</p>
                        </div>

                        <div class="wp-card">
                            <div class="wp-sec-head">
                                <span class="wp-num">7</span>
                                <h2 id="security">Security and Compliance</h2>
                            </div>
                            <p>Security is a top priority for Ocean Coin. We employ advanced encryption techniques,
                                multi-signature wallets, and regular security audits to protect user assets and data.
                                Additionally, we adhere to regulatory standards and compliance requirements to ensure the
                                legitimacy and transparency of our operations.</p>
                        </div>

                        <div class="wp-card">
                            <div class="wp-sec-head">
                                <span class="wp-num">8</span>
                                <h2 id="roadmap">Roadmap</h2>
                            </div>
                            <div class="wp-road">
                                <div class="wp-road__item">
                                    <span class="wp-road__tag">Q3 2024</span>
                                    <ul>
                                        <li>Launch of Ocean Coin on Ocean Trade platform</li>
                                        <li>Begin presale and mining operations</li>
                                        <li>Establish initial gaming partnerships</li>
                                    </ul>
                                </div>
                                <div class="wp-road__item">
                                    <span class="wp-road__tag">Q4 2024</span>
                                    <ul>
                                        <li>Expand partnerships with additional gaming platforms</li>
                                        <li>Launch OCN integration on partner platforms</li>
                                        <li>Initiate marketing and community engagement campaigns</li>
                                    </ul>
                                </div>
                                <div class="wp-road__item">
                                    <span class="wp-road__tag">Q1 2025</span>
                                    <ul>
                                        <li>Introduce additional features and enhancements to the Ocean Trade platform
                                        </li>
                                        <li>Conduct user feedback and platform optimization</li>
                                        <li>Expand ecosystem development initiatives</li>
                                    </ul>
                                    <span class="wp-road__price">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 16 10 10l3.5 3.5L20 7" />
                                            <path d="M15 7h5v5" />
                                        </svg>
                                        Target Price: 0.015432099 USDT
                                    </span>
                                </div>
                                <div class="wp-road__item">
                                    <span class="wp-road__tag">Q2 2025</span>
                                    <ul>
                                        <li>Further integration with gaming platforms</li>
                                        <li>Expand reward mechanisms and partnership benefits</li>
                                    </ul>
                                    <span class="wp-road__price">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 16 10 10l3.5 3.5L20 7" />
                                            <path d="M15 7h5v5" />
                                        </svg>
                                        Target Price: 0.77160495 USDT
                                    </span>
                                </div>
                                <div class="wp-road__item">
                                    <span class="wp-road__tag">Q4 2025</span>
                                    <ul>
                                        <li>Full-scale deployment of Ocean Coin across partner platforms</li>
                                        <li>Continuous ecosystem growth and development</li>
                                    </ul>
                                    <span class="wp-road__price">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 16 10 10l3.5 3.5L20 7" />
                                            <path d="M15 7h5v5" />
                                        </svg>
                                        Target Price: 1.5432099 USDT
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="wp-card">
                            <div class="wp-sec-head">
                                <span class="wp-num">9</span>
                                <h2 id="team">Team and Advisors</h2>
                            </div>
                            <p>Our team comprises seasoned professionals with extensive experience in blockchain
                                technology, cryptocurrency, and the gaming industry. We are supported by a panel of
                                advisors who provide strategic insights and guidance to ensure the successful development
                                and implementation of Ocean Coin.</p>

                            <div class="wp-sec-head">
                                <span class="wp-num">10</span>
                                <h2 id="conclusion">Conclusion</h2>
                            </div>
                            <p>Ocean Coin (OCN) is poised to transform the gaming industry by providing a secure,
                                efficient, and versatile digital currency for in-game transactions and rewards. Our
                                innovative approach and strategic partnerships position us for success in the rapidly
                                growing gaming market. We invite you to join us on this exciting journey and become a
                                part of the Ocean Coin ecosystem.</p>
                        </div>

                        <div class="wp-card wp-contact">
                            <div class="wp-sec-head">
                                <span class="wp-num">11</span>
                                <h2 id="contact">Contact Information</h2>
                            </div>
                            <p>For more information, please visit our website or contact us at:</p>
                            <ul>
                                <li>
                                    <span class="wp-contact__ico">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="8.6" />
                                            <path d="M3.6 12h16.8M12 3.4c2.2 2.4 3.4 5.3 3.4 8.6s-1.2 6.2-3.4 8.6c-2.2-2.4-3.4-5.3-3.4-8.6S9.8 5.8 12 3.4Z" />
                                        </svg>
                                    </span>
                                    <span><strong>Website:</strong> <a href="http://www.oceantradehub.com" target="_blank"
                                            rel="noopener">www.oceantradehub.com</a></span>
                                </li>
                                <li>
                                    <span class="wp-contact__ico">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="3.5" y="5.5" width="17" height="13" rx="2.6" />
                                            <path d="m4.5 7.5 7.5 5.5 7.5-5.5" />
                                        </svg>
                                    </span>
                                    <span><strong>Email:</strong> <a
                                            href="mailto:info@oceantrade.com">info@oceantrade.com</a></span>
                                </li>
                                <li>
                                    <span class="wp-contact__ico">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M20 4.5 3.8 10.8l5 1.8 1.8 5L20 4.5Z" />
                                            <path d="m8.8 12.6 5.2-3.4" />
                                        </svg>
                                    </span>
                                    <span>
                                        <strong>Social Media:</strong>
                                        <a href="https://twitter.com/oceantrade" target="_blank" rel="noopener">Twitter</a>,
                                        <a href="https://www.linkedin.com/company/oceantrade" target="_blank"
                                            rel="noopener">LinkedIn</a>,
                                        <a href="https://t.me/oceantrade" target="_blank" rel="noopener">Telegram</a>
                                    </span>
                                </li>
                            </ul>
                            <p class="wp-contact__tag">Discover. Trade. Thrive. Ocean Coin - Empowering the Future of
                                Gaming.</p>
                        </div>
                    </article>
                </div>
PAGECONTENT1,
        ],
        [
            'category' => 'Terms Conditions',
            'name'     => 'Terms and Conditions',
            'slug'     => 'terms-conditions',
            'date'     => null,
            'content'  => <<<'PAGECONTENT2'
                <div class="tc-layout">
                    <!-- Table of contents -->
                    <aside class="tc-card tc-toc">
                        <h2 class="tc-card__title">
                            <span class="tc-bar"></span>
                            Table of Contents
                        </h2>
                        <ol>
                            <li><a href="#tc-1">Introduction</a></li>
                            <li><a href="#tc-2">Acceptance of Terms</a></li>
                            <li><a href="#tc-3">Use of the Platform</a></li>
                            <li><a href="#tc-4">Content</a></li>
                            <li><a href="#tc-5">Payments and Fees</a></li>
                            <li><a href="#tc-6">Termination</a></li>
                            <li><a href="#tc-7">Limitation of Liability</a></li>
                            <li><a href="#tc-8">Governing Law</a></li>
                            <li><a href="#tc-9">Changes to Terms</a></li>
                            <li><a href="#tc-10">Contact Us</a></li>
                        </ol>
                    </aside>

                    <!-- Sections -->
                    <article class="tc-article">
                        <div class="tc-card">
                            <div class="tc-sec-head">
                                <span class="tc-num">1</span>
                                <h2 id="tc-1">Introduction</h2>
                            </div>
                            <p>Welcome to Ocean Trade! These Terms and Conditions govern your use of our platform,
                                including any related mobile applications and services provided by us.</p>

                            <div class="tc-sec-head">
                                <span class="tc-num">2</span>
                                <h2 id="tc-2">Acceptance of Terms</h2>
                            </div>
                            <p>By accessing or using our platform, you agree to be bound by these Terms and Conditions
                                and our Privacy Policy. If you do not agree to all of these terms, you may not access
                                or use the platform.</p>
                        </div>

                        <div class="tc-card">
                            <div class="tc-sec-head">
                                <span class="tc-num">3</span>
                                <h2 id="tc-3">Use of the Platform</h2>
                            </div>
                            <p><strong>a. License:</strong> We grant you a limited, non-exclusive, non-transferable
                                license to access and use the platform for your personal or internal business
                                purposes.</p>
                            <p><strong>b. User Accounts:</strong> You may need to create an account to use certain
                                features of the platform. You are responsible for maintaining the confidentiality of
                                your account information and for all activities that occur under your account.</p>
                            <p><strong>c. Prohibited Activities:</strong> You agree not to engage in any activity
                                that:</p>
                            <ul class="tc-list">
                                <li>
                                    <span class="tc-dot tc-dot--pink"></span>
                                    <span>Violates any laws or regulations.</span>
                                </li>
                                <li>
                                    <span class="tc-dot tc-dot--gold"></span>
                                    <span>Infringes on the rights of others.</span>
                                </li>
                                <li>
                                    <span class="tc-dot tc-dot--teal"></span>
                                    <span>Interferes with or disrupts the platform or its servers.</span>
                                </li>
                                <li>
                                    <span class="tc-dot tc-dot--violet"></span>
                                    <span>Attempts to gain unauthorized access to any part of the platform.</span>
                                </li>
                            </ul>
                        </div>

                        <div class="tc-card">
                            <div class="tc-sec-head">
                                <span class="tc-num">4</span>
                                <h2 id="tc-4">Content</h2>
                            </div>
                            <p><strong>a. User-Generated Content:</strong> You retain ownership of any content you
                                submit or upload to the platform ("User Content"). By submitting User Content, you
                                grant us a worldwide, royalty-free, perpetual, irrevocable license to use, modify,
                                reproduce, and distribute the User Content.</p>
                            <p><strong>b. Intellectual Property:</strong> All content and materials available on the
                                platform, including but not limited to text, graphics, logos, button icons, images,
                                audio clips, data compilations, and software, are the property of Ocean Trade or its
                                licensors and are protected by intellectual property laws.</p>
                        </div>

                        <div class="tc-card tc-card--pay">
                            <div class="tc-sec-head">
                                <span class="tc-num">5</span>
                                <h2 id="tc-5">Payments and Fees</h2>
                            </div>
                            <div class="tc-pay">
                                <div class="tc-pay__item tc-pay__item--teal">
                                    <span class="tc-pay__ico">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="8.5" />
                                            <path d="M12 7.5v9M14.6 9.6c-.6-.8-1.5-1.2-2.6-1.2-1.4 0-2.5.8-2.5 1.9 0 2.6 5.2 1.2 5.2 3.9 0 1.2-1.2 2-2.7 2-1.2 0-2.2-.5-2.8-1.3" />
                                        </svg>
                                    </span>
                                    <div>
                                        <strong>Accepted Currency</strong>
                                        <p>All payments on our platform are accepted in USDT (Tether). A minimum
                                            deposit and withdrawal amount of 20 USDT or above apply.</p>
                                    </div>
                                </div>
                                <div class="tc-pay__item tc-pay__item--gold">
                                    <span class="tc-pay__ico">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 16 10 10l3.5 3.5L20 7" />
                                            <path d="M15 7h5v5" />
                                        </svg>
                                    </span>
                                    <div>
                                        <strong>Withdrawal Fee</strong>
                                        <p>A 5% withdrawal fee is applicable whenever a customer makes a withdrawal
                                            from their account.</p>
                                    </div>
                                </div>
                                <div class="tc-pay__item tc-pay__item--pink">
                                    <span class="tc-pay__ico">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="8.5" />
                                            <path d="m8.8 8.8 6.4 6.4M15.2 8.8l-6.4 6.4" />
                                        </svg>
                                    </span>
                                    <div>
                                        <strong>No Refund Policy</strong>
                                        <p>We operate under a strictly no-refund policy. All transactions made on the
                                            platform are final.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tc-card">
                            <div class="tc-sec-head">
                                <span class="tc-num">6</span>
                                <h2 id="tc-6">Termination</h2>
                            </div>
                            <p>We reserve the right to suspend or terminate your access to the platform at any time,
                                with or without cause and with or without notice.</p>

                            <div class="tc-sec-head">
                                <span class="tc-num">7</span>
                                <h2 id="tc-7">Limitation of Liability</h2>
                            </div>
                            <p>To the fullest extent permitted by law, we disclaim all warranties, express or implied,
                                regarding the platform and your use thereof. We shall not be liable for any indirect,
                                incidental, special, consequential, or punitive damages arising out of or relating to
                                your use of the platform.</p>

                            <div class="tc-sec-head">
                                <span class="tc-num">8</span>
                                <h2 id="tc-8">Governing Law</h2>
                            </div>
                            <p>These Terms and Conditions shall be governed by and construed in accordance with the
                                laws of the State of California, United States, without regard to its conflict of law
                                principles. We are based in California at present and are constantly working on
                                expanding to other jurisdictions.</p>

                            <div class="tc-sec-head">
                                <span class="tc-num">9</span>
                                <h2 id="tc-9">Changes to Terms</h2>
                            </div>
                            <p>We may revise these Terms and Conditions from time to time. The most current version
                                will always be available on the platform. By continuing to use the platform after
                                revisions become effective, you agree to be bound by the revised Terms and
                                Conditions.</p>
                        </div>

                        <div class="tc-card tc-contact">
                            <div class="tc-sec-head">
                                <span class="tc-num">10</span>
                                <h2 id="tc-10">Contact Us</h2>
                            </div>
                            <p>If you have any questions about these Terms and Conditions, please contact us at
                                [Contact Information].</p>
                            <p class="tc-contact__tag">Get in touch</p>
                        </div>
                    </article>
                </div>
PAGECONTENT2,
        ],
        [
            'category' => 'Privacy Policy',
            'name'     => 'Privacy Policy',
            'slug'     => 'privacy-policy',
            'date'     => '2024-07-07',
            'content'  => <<<'PAGECONTENT3'
                <div class="pp-layout">
                    <!-- Contents -->
                    <aside class="pp-card pp-toc">
                        <h2 class="pp-card__title">
                            <span class="pp-bar"></span>
                            Contents
                        </h2>
                        <ol>
                            <li><a href="#pp-1">Information We Collect</a></li>
                            <li><a href="#pp-2">How We Use Your Information</a></li>
                            <li><a href="#pp-3">Disclosure of Your Information</a></li>
                            <li><a href="#pp-4">Security of Your Information</a></li>
                            <li><a href="#pp-5">Your Privacy Rights</a></li>
                            <li><a href="#pp-6">Children’s Privacy</a></li>
                            <li><a href="#pp-7">Changes to This Privacy Policy</a></li>
                            <li><a href="#pp-8">Contact Us</a></li>
                            <li><a href="#pp-9">Data Retention</a></li>
                            <li><a href="#pp-10">Additional Information</a></li>
                        </ol>
                    </aside>

                    <!-- Article -->
                    <article class="pp-article">
                        <div class="pp-card">
                            <h2 class="pp-intro__title">Privacy Policy</h2>
                            <p>Welcome to Ocean Trade ("we," "us," or "our"). Your privacy is important to us, and we
                                are committed to protecting your personal information. This Privacy Policy explains how
                                we collect, use, disclose, and safeguard your information when you visit our website
                                [www.oceantradeai.com] and use our services. Please read this Privacy Policy carefully.
                                If you do not agree with the terms of this Privacy Policy, please do not access the
                                site.</p>

                            <div class="pp-sec-head">
                                <span class="pp-num">1</span>
                                <h2 id="pp-1">Information We Collect</h2>
                            </div>
                            <p>We may collect information about you in a variety of ways. The information we may
                                collect on the Site includes:</p>

                            <div class="pp-subs">
                                <div class="pp-sub pp-sub--pink">
                                    <h3>Personal Data</h3>
                                    <ul class="pp-list">
                                        <li>Identifiable information such as your name, shipping address, email
                                            address, and telephone number.</li>
                                        <li>Demographic information, such as your age, gender, hometown, and interests
                                            that you voluntarily give to us when you register with the Site or when
                                            you choose to participate in various activities related to the Site.</li>
                                    </ul>
                                </div>
                                <div class="pp-sub pp-sub--gold">
                                    <h3>Financial Data</h3>
                                    <ul class="pp-list">
                                        <li>Financial information, such as data related to your payment method (e.g.,
                                            valid credit card number, card brand, expiration date) that we may collect
                                            when you purchase, order, return, exchange, or request information about
                                            our services from the Site.</li>
                                    </ul>
                                </div>
                                <div class="pp-sub pp-sub--teal">
                                    <h3>Transaction Data</h3>
                                    <ul class="pp-list">
                                        <li>Details about payments to and from you and other details of products and
                                            services you have purchased from us.</li>
                                    </ul>
                                </div>
                                <div class="pp-sub pp-sub--violet">
                                    <h3>Technical Data</h3>
                                    <ul class="pp-list">
                                        <li>Internet or other electronic network activity information, such as your
                                            browsing history, search history, and information regarding your
                                            interaction with our website or advertisements.</li>
                                    </ul>
                                </div>
                                <div class="pp-sub pp-sub--blue">
                                    <h3>Usage Data</h3>
                                    <ul class="pp-list">
                                        <li>Information about how you use our website, products, and services.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="pp-card">
                            <div class="pp-sec-head">
                                <span class="pp-num">2</span>
                                <h2 id="pp-2">How We Use Your Information</h2>
                            </div>
                            <p>We use the information we collect in the following ways:</p>
                            <ul class="pp-check">
                                <li>To provide, operate, and maintain our services.</li>
                                <li>To improve, personalize, and expand our website and services.</li>
                                <li>To understand and analyze how you use our website and services.</li>
                                <li>To develop new products, services, features, and functionality.</li>
                                <li>To process your transactions and manage your orders.</li>
                                <li>To communicate with you, either directly or through one of our partners, including
                                    for customer service, to provide you with updates and other information relating to
                                    the website, and for marketing and promotional purposes.</li>
                                <li>To send you emails and notifications.</li>
                                <li>To find and prevent fraud.</li>
                                <li>To comply with legal obligations and protect our rights.</li>
                                <li>To enforce our terms, conditions, and policies.</li>
                            </ul>

                            <div class="pp-sec-head">
                                <span class="pp-num">3</span>
                                <h2 id="pp-3">Disclosure of Your Information</h2>
                            </div>
                            <p>We may share the information we have collected about you in certain situations. Your
                                information may be disclosed as follows:</p>

                            <div class="pp-subs">
                                <div class="pp-sub pp-sub--pink">
                                    <h3>By Law or to Protect Rights</h3>
                                    <ul class="pp-list">
                                        <li>If we believe the release of information about you is necessary to respond
                                            to legal processes, to investigate or remedy potential violations of our
                                            policies, or to protect the rights, property, and safety of others, we may
                                            share your information as permitted or required by any applicable law,
                                            rule, or regulation.</li>
                                    </ul>
                                </div>
                                <div class="pp-sub pp-sub--gold">
                                    <h3>Service Providers</h3>
                                    <ul class="pp-list">
                                        <li>We may share your information with third parties that perform services for
                                            us or on our behalf, including payment processing, data analysis, email
                                            delivery, hosting services, customer service, and marketing assistance.
                                        </li>
                                    </ul>
                                </div>
                                <div class="pp-sub pp-sub--teal">
                                    <h3>Marketing Communications</h3>
                                    <ul class="pp-list">
                                        <li>With your consent, or with an opportunity for you to withdraw consent, we
                                            may share your information with third parties for marketing purposes, as
                                            permitted by law.</li>
                                    </ul>
                                </div>
                                <div class="pp-sub pp-sub--violet">
                                    <h3>Business Transfers</h3>
                                    <ul class="pp-list">
                                        <li>We may share or transfer your information in connection with, or during
                                            negotiations of, any merger, sale of company assets, financing, or
                                            acquisition of all or a portion of our business to another company.</li>
                                    </ul>
                                </div>
                                <div class="pp-sub pp-sub--blue">
                                    <h3>Affiliates</h3>
                                    <ul class="pp-list">
                                        <li>We may share your information with our affiliates, in which case we will
                                            require those affiliates to honor this Privacy Policy.</li>
                                    </ul>
                                </div>
                                <div class="pp-sub pp-sub--pink">
                                    <h3>Business Partners</h3>
                                    <ul class="pp-list">
                                        <li>We may share your information with our business partners to offer you
                                            certain products, services, or promotions.</li>
                                    </ul>
                                </div>
                                <div class="pp-sub pp-sub--gold">
                                    <h3>Other Third Parties</h3>
                                    <ul class="pp-list">
                                        <li>We may share your information with advertisers and investors for the
                                            purpose of conducting general business analysis. We may also share your
                                            information with such third parties for marketing purposes, as permitted
                                            by law.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="pp-card">
                            <div class="pp-sec-head">
                                <span class="pp-num">4</span>
                                <h2 id="pp-4">Security of Your Information</h2>
                            </div>
                            <p>We use administrative, technical, and physical security measures to help protect your
                                personal information. While we have taken reasonable steps to secure the personal
                                information you provide to us, please be aware that despite our efforts, no security
                                measures are perfect or impenetrable, and no method of data transmission can be
                                guaranteed against any interception or other type of misuse.</p>

                            <div class="pp-sec-head">
                                <span class="pp-num">5</span>
                                <h2 id="pp-5">Your Privacy Rights</h2>
                            </div>
                            <p>Depending on your location, you may have the following rights regarding your personal
                                information:</p>

                            <div class="pp-subs">
                                <div class="pp-sub pp-sub--pink">
                                    <h3>Access and Data Portability</h3>
                                    <ul class="pp-list">
                                        <li>You have the right to access the information we hold about you and to obtain
                                            a copy of this information in a structured, machine-readable format.</li>
                                    </ul>
                                </div>
                                <div class="pp-sub pp-sub--gold">
                                    <h3>Rectification</h3>
                                    <ul class="pp-list">
                                        <li>You have the right to request that we correct any inaccuracies in your
                                            personal information.</li>
                                    </ul>
                                </div>
                                <div class="pp-sub pp-sub--teal">
                                    <h3>Erasure</h3>
                                    <ul class="pp-list">
                                        <li>You have the right to request that we delete your personal information,
                                            subject to certain exceptions.</li>
                                    </ul>
                                </div>
                                <div class="pp-sub pp-sub--violet">
                                    <h3>Restrict Processing</h3>
                                    <ul class="pp-list">
                                        <li>You have the right to request that we restrict the processing of your
                                            personal information under certain circumstances.</li>
                                    </ul>
                                </div>
                                <div class="pp-sub pp-sub--blue">
                                    <h3>Object to Processing</h3>
                                    <ul class="pp-list">
                                        <li>You have the right to object to the processing of your personal information
                                            where we are relying on a legitimate interest and there is something about
                                            your particular situation which makes you want to object to processing on
                                            this ground.</li>
                                    </ul>
                                </div>
                                <div class="pp-sub pp-sub--pink">
                                    <h3>Withdraw Consent</h3>
                                    <ul class="pp-list">
                                        <li>If we are processing your personal information based on your consent, you
                                            have the right to withdraw your consent at any time. Withdrawing your
                                            consent will not affect the lawfulness of the processing before your
                                            consent was withdrawn.</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="pp-sec-head">
                                <span class="pp-num">6</span>
                                <h2 id="pp-6">Children’s Privacy</h2>
                            </div>
                            <p>Our services are not intended for use by children under the age of 18. We do not
                                knowingly collect or solicit personal information from children under 18. If we learn
                                that we have collected personal information from a child under age 18, we will delete
                                that information as quickly as possible.</p>
                        </div>

                        <div class="pp-card">
                            <div class="pp-sec-head">
                                <span class="pp-num">7</span>
                                <h2 id="pp-7">Changes to This Privacy Policy</h2>
                            </div>
                            <p>We may update this Privacy Policy from time to time in order to reflect, for example,
                                changes to our practices or for other operational, legal, or regulatory reasons. We
                                will notify you of any changes by posting the new Privacy Policy on our website. You
                                are advised to review this Privacy Policy periodically for any changes. Changes to this
                                Privacy Policy are effective when they are posted on this page.</p>

                            <div class="pp-sec-head">
                                <span class="pp-num">8</span>
                                <h2 id="pp-8">Contact Us</h2>
                            </div>
                            <p>If you have any questions or concerns about this Privacy Policy, please contact us:</p>
                            <div class="pp-contact">
                                <span class="pp-contact__ico">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3.5" y="5.5" width="17" height="13" rx="2.6" />
                                        <path d="m4.5 7.5 7.5 5.5 7.5-5.5" />
                                    </svg>
                                </span>
                                <span><strong>Email:</strong> <a
                                        href="mailto:privacy@oceantradeai.com">privacy@oceantradeai.com</a></span>
                            </div>

                            <div class="pp-sec-head">
                                <span class="pp-num">9</span>
                                <h2 id="pp-9">Data Retention</h2>
                            </div>
                            <p>We will retain your personal information only for as long as is necessary to ensure the
                                purposes set out in this Privacy Policy, unless a longer retention period is required
                                or permitted by law (such as tax, accounting, or other legal requirements). When we
                                have no ongoing legitimate business need to process your personal information, we will
                                either delete or anonymize it, or, if this is not possible (for example, because your
                                personal information has been stored in backup archives), then we will securely store
                                your personal information and isolate it from any further processing until deletion is
                                possible.</p>

                            <div class="pp-sec-head">
                                <span class="pp-num">10</span>
                                <h2 id="pp-10">Additional Information</h2>
                            </div>
                            <p>If you are a resident of the European Economic Area (EEA), you have certain data
                                protection rights. Ocean Trade aims to take reasonable steps to allow you to correct,
                                amend, delete, or limit the use of your personal information.</p>

                            <p>If you have any questions about this Privacy Policy, please contact us using the
                                information provided in section 8.</p>
                        </div>
                    </article>
                </div>
PAGECONTENT3,
        ],
        ];

        foreach ($pages as $page) {
            $this->seedPage($page);
        }

        $this->seedFaq();
    }

    /**
     * Insert (or refresh) the single body post of a content page.
     */
    private function seedPage(array $page): void
    {
        $category = PostCategory::firstOrCreate(
            ['name' => $page['category']],
            ['status' => 1]
        );

        $post = Post::where('categoryId', $category->id)
            ->where('slug', $page['slug'])
            ->first();

        if (!$post) {
            $post = new Post();
            $post->name = $page['name'];
            $post->slug = $page['slug'];
            $post->categoryId = $category->id;
        }

        $post->description_full = $page['content'];
        $post->status = 1;

        // Admin postrow() resolves entry_by->name, so it must never be null.
        $post->entry_by = $post->entry_by ?: 1;

        $post->save();

        if (!empty($page['date'])) {
            // Keep the published date of the original static page (shown as
            // "Last Updated" on /privacy-policy). Written directly so neither
            // Eloquent's freshTimestamp() nor MySQL's ON UPDATE CURRENT_TIMESTAMP
            // can overwrite it when the seeder runs again.
            DB::table('posts')
                ->where('id', $post->id)
                ->update([
                    'created_at' => $page['date'],
                    'updated_at' => $page['date'],
                ]);
        }
    }

    /**
     * Insert (or refresh) the FAQ entries — one post per question/answer.
     */
    private function seedFaq(): void
    {
        $category = PostCategory::firstOrCreate(
            ['name' => 'FAQ'],
            ['status' => 1]
        );

        $items = [
        ['question' => 'What is Ocean Trade AI?', 'answer' => 'Ocean Trade AI is an AI-powered trading platform designed to use advanced technology, quantitative analysis and automated trading strategies to identify potential opportunities across global financial markets.'],
        ['question' => 'How does Ocean Trade AI work?', 'answer' => 'The platform uses AI-driven analysis and quantitative trading strategies to monitor market conditions, identify potential trading opportunities and support automated trading operations.'],
        ['question' => 'Which markets does Ocean Trade AI support?', 'answer' => 'Ocean Trade AI is designed to cover four major markets: Cryptocurrency, Foreign Exchange (Forex), Stocks and Equities, Commodities. Market availability may depend on platform development and supported trading infrastructure.'],
        ['question' => 'Do I need trading experience to participate?', 'answer' => 'No advanced trading knowledge is required to use the platform. Ocean Trade AI is designed to simplify access to technology-driven trading services. Users should still understand the associated risks before participating.'],
        ['question' => 'How can I get started with Ocean Trade AI?', 'answer' => 'You can get started by visiting our official website or downloading the official application, creating an account, completing any required verification and following the available account participation instructions.'],
        ['question' => 'Does Ocean Trade AI guarantee profits?', 'answer' => 'No. Trading involves financial risk, and profits are never guaranteed. Market conditions can change rapidly, and users may experience losses, including the loss of some or all of their invested capital. Past performance does not guarantee future results.'],
        ['question' => 'How does Ocean Trade AI generate potential trading opportunities?', 'answer' => 'The platform is designed to analyse market prices, price differences, liquidity and other quantitative indicators to identify potential opportunities, including arbitrage opportunities. Actual results depend on market conditions, execution costs and trading risks.'],
        ['question' => 'Can I monitor my account and trading performance?', 'answer' => 'The platform is designed to provide account-related information and trading performance reports through its digital interface. Available reporting features may depend on the version and services offered.'],
        ['question' => 'How can I deposit or withdraw funds?', 'answer' => 'Users can follow the supported deposit and withdrawal procedures displayed in their accounts. Available payment methods, minimum amounts, processing times and applicable fees will be communicated through official platform channels.'],
        ['question' => 'How can I contact Ocean Trade AI support?', 'answer' => 'For assistance with registration, account access, platform features or general enquiries, please contact Ocean Trade AI through the official website or authorised customer support channels.'],
        ];

        // Remove stale FAQ rows that are no longer part of the seed data.
        $keepSlugs = array_map(fn ($i) => Str::slug($i['question']), $items);
        Post::where('categoryId', $category->id)
            ->whereNotIn('slug', $keepSlugs)
            ->delete();

        foreach ($items as $item) {
            $slug = Str::slug($item['question']);

            $post = Post::where('categoryId', $category->id)
                ->where('slug', $slug)
                ->first();

            if (!$post) {
                $post = new Post();
                $post->name = $item['question'];
                $post->slug = $slug;
                $post->categoryId = $category->id;
            }

            $post->question = $item['question'];
            $post->answer = $item['answer'];
            $post->status = 1;

            // Admin postrow() resolves entry_by->name, so it must never be null.
            $post->entry_by = $post->entry_by ?: 1;
            $post->save();
        }
    }
}
