<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;

/**
 * Seeds the "Latest Insights" articles shown on the home, about and blog pages.
 *
 * Images live in public/BlogImages (free-to-use Unsplash photos).
 * Re-running the seeder is safe: rows are matched on title.
 */
class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $blogs = [
            [
                'title'       => 'The 2026 RAM Shortage: Smart Ways to Build or Upgrade Your PC',
                'image'       => 'BlogImages/ram-shortage-2026.jpg',
                'date'        => '2026-12-22',
                'tag'         => 'RAM, DDR5, Memory Prices, PC Upgrade, Buying Guide',
                'description' => 'DDR5 memory prices hit record highs in late 2026 as chip makers shifted production to AI data centres, and experts expect relief to take months to reach shoppers. '
                    . 'The good news: you can still build smart. For most gaming and office builds, 32GB is the sweet spot, and 16GB is still enough for everyday work. '
                    . 'Buy a matched two-stick kit so you can add more later, reuse DDR4 platforms where it makes sense, and ask the NovaLink team for current stock and pricing before you decide.',
            ],
            [
                'title'       => 'SSD Prices Are Falling: Is Now the Time to Upgrade Your Storage?',
                'image'       => 'BlogImages/ssd-upgrade-2026.jpg',
                'date'        => '2026-12-18',
                'tag'         => 'SSD, NVMe, Storage Upgrade, PC Performance, Laptop Upgrade',
                'description' => 'While RAM and graphics cards stay expensive, SSDs are moving the other way as NAND flash prices ease. '
                    . 'That makes storage the best-value upgrade right now. Swapping an old hard drive for an NVMe SSD can cut boot times to seconds and make even an older PC or laptop feel new. '
                    . 'Check whether your motherboard has a free M.2 slot, choose at least 1TB for games, and clone your old drive so you keep all your files. Our technicians can do the swap for you in-store.',
            ],
            [
                'title'       => 'Still Using Windows 10? Here Is What You Should Do Now',
                'image'       => 'BlogImages/windows-10-end-of-support.jpg',
                'date'        => '2026-12-14',
                'tag'         => 'Windows 10, Windows 11, Security, Upgrade, Tech Advice',
                'description' => 'Microsoft ended mainstream support for Windows 10 on 14 October 2025, so PCs that are still running it no longer receive regular security fixes. '
                    . 'Your computer keeps working, but it becomes easier for viruses and malware to get in. '
                    . 'If your PC meets the requirements, the upgrade to Windows 11 is free through Windows Update. If it does not, an SSD or RAM upgrade may help, or it may be time for a new machine. '
                    . 'Back up your files first, then visit NovaLink for a free compatibility check.',
            ],
            [
                'title'       => 'Do You Really Need an AI PC? Copilot+ Laptops Explained',
                'image'       => 'BlogImages/ai-pc-copilot-laptops.jpg',
                'date'        => '2026-12-10',
                'tag'         => 'AI PC, Copilot+, NPU, Laptops, Buying Guide',
                'description' => 'Almost every new laptop now advertises "AI", but what does it mean? Copilot+ PCs include an NPU (a chip for AI tasks) rated at 40+ TOPS, plus at least 16GB of RAM. '
                    . 'It powers features like live captions, smarter search and background blur on video calls while saving battery. '
                    . 'For most buyers, though, the screen, battery life, RAM and storage still matter more than the NPU. Treat 16GB of RAM as the minimum, and choose a dedicated graphics card if you want to run larger AI tools locally.',
            ],
            [
                'title'       => 'Graphics Card Buying Guide: Getting the Best GPU for Your Budget',
                'image'       => 'BlogImages/gpu-buying-guide-2027.jpg',
                'date'        => '2026-12-05',
                'tag'         => 'GPU, Graphics Card, Gaming, NVIDIA, AMD',
                'description' => 'GPU prices have climbed for several months in a row, driven by the same memory shortage affecting RAM, and analysts expect them to stay high into 2027. '
                    . 'So pick carefully. Match the card to your monitor: 1080p gaming does not need a flagship card. Look for at least 12GB of video memory for new games, check that your power supply and case can fit it, and compare frame-rate reviews rather than model numbers. '
                    . 'Not sure which card suits your build? Try our Build My PC tool or talk to our team.',
            ],
            [
                'title'       => 'Planning a Gaming PC for 2027? Where to Spend and Where to Save',
                'image'       => 'BlogImages/gaming-pc-build-2027.jpg',
                'date'        => '2026-11-28',
                'tag'         => 'Gaming PC, Custom PC, PC Build, Budget Tips, NovaLink Builds',
                'description' => 'With component prices expected to stay high in 2027, a balanced build gives you the most for your money. '
                    . 'Spend on the graphics card and a quality power supply, because they decide your gaming performance and your system\'s safety. '
                    . 'Save by choosing a mid-range CPU, 32GB of RAM instead of 64GB, and a fast 1TB NVMe SSD you can expand later. Good airflow matters more than RGB lighting. '
                    . 'Plan your parts with our Build My PC tool, and NovaLink will assemble and test it for you.',
            ],
        ];

        foreach ($blogs as $blog) {
            // created_at follows the article date so Blog::latest() lists them newest first.
            Blog::firstOrNew(['title' => $blog['title']])
                ->forceFill($blog + ['created_at' => $blog['date'] . ' 09:00:00'])
                ->save();
        }
    }
}
