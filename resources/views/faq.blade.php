<x-layout title="Frequently Asked Questions">

    <div class="section container measure">
        <div class="dialog" aria-labelledby="dialog-title">
            <header class="dialog__header">
                <h1 class="h3" id="dialog-title">Frequently Asked Questions</h1>
            </header>
            <div class="dialog__body">
                <div class="content">
                    <h4 class="color-accent">What is Omnislash?</h4>
                    <p>
                        Omnislash is a platform for discovering, tracking, reviewing, recommending, and discussing JRPG video games.
                    </p>

                    <h4 class="color-accent">What's a JRPG?</h4>
                    <p>
                        JRPG stands for "Japanese Role-Playing Game", which are traditionally developed in Japan.
                    </p>

                    <h4 class="color-accent">Are all RPGs made in Japan JRPGs?</h4>
                    <p>
                        Not necessarily. There are RPGs made in Japan, such as Dark Souls and Dragon's Dogma, that are generally not considered JRPGs.
                        Similarly, there are games made outside of Japan that many would classify as JRPGs, such as Chained Echoes.
                    </p>
                    <p>
                        It's best to view JRPGs as games rooted in Japanese culture alongside a few typical traits such as turn-based combat (e.g. Dragon Quest), action combat (e.g. Kingdom Hearts, NieR: Automata), character progression and customization, and fantasy elements.
                    </p>

                    <p>
                        For a deeper dive into the origin and what defines a JRPG, check out <a class="external-link" href="https://www.youtube.com/watch?v=qIB75Hrh-QA" target="_blank" rel="noopener">The History of JRPGs: Ep. 1</a> by <a href="https://www.youtube.com/@ResonantArc" target="_blank" rel="noopener">Resonant Arc</a>. I also highly recommend watching their other videos!
                    </p>

                    <h4 class="color-accent">How are games grouped?</h4>
                    <p>
                        Here are the guidelines I follow when deciding whether games should share a page or have separate pages.
                        <div class="alert bg-warning-soft text-sm">
                            <p>
                                These guidelines aren't set in stone and may change over time. If you have feedback on this process, please share it in the <a href="{{ route('waterhole.channels.show', 'ideas')  }}">#ideas</a> channel on our <a href="{{ route('waterhole.home') }}">community forums</a>!
                            </p>
                        </div>
                    </p>

                    <h5>Shared Pages</h5>
                    <ul>
                        <li>Multiplatform games</li>
                        <li>
                            Ports/Remasters
                            <ul>
                                <li>
                                    Example: <em><a href="{{ route('games.show', 'xenoblade-chronicles') }}">Xenoblade Chronicles</a></em> (Nintendo Wii) will be grouped together with <em class="color-muted">Xenoblade Chronicles 3D</em> (New Nintendo 3DS).
                                </li>
                            </ul>
                        </li>
                    </ul>

                    <h5>Separate Pages</h5>
                    <ul>
                        <li>Remakes
                            <ul>
                                <li>
                                    Examples: <em><a href="{{ route('games.show', 'super-mario-rpg') }}">Super Mario RPG</a></em> (Switch) and <em><a href="{{ route('games.show', 'final-fantasy-iii-2006') }}">Final Fantasy III</a></em> (Nintendo DS)
                                </li>
                            </ul>
                        </li>
                        <li>Ports/Remasters that add new content (story, gameplay changes, etc.)
                            <ul>
                                <li>
                                    Example: <em><a href="{{ route('games.show', 'xenoblade-chronicles-definitive-edition') }}">Xenoblade Chronicles: Definitive Edition</a></em>
                                </li>
                            </ul>
                        </li>
                    </ul>

                    <h5>Collections and Compilations</h5>
                    <p>
                        Collections will be reviewed individually to determine whether they should be added. Collections that offer no new content will likely be excluded. Global releases such as <em><a href="{{ route('games.show', 'kingdom-hearts-hd-15-remix') }}">Kingdom Hearts HD 1.5 Remix</a></em> and <em><a href="{{ route('games.show', 'lunar-remastered-collection') }}">Lunar Remastered Collection</a></em> will typically have their own pages.
                    </p>
                    <p>
                        Some region-exclusive collections may be split into separate pages. For example, <em class="color-muted">Kingdom Hearts II Final Mix+</em>, a Japanese exclusive for the PS2, will be split into two pages:
                    </p>
                    <ul>
                        <li><em><a href="{{ route('games.show', 'kingdom-hearts-ii-final-mix') }}">Kingdom Hearts II Final Mix</a></em></li>
                        <li><em><a href="{{ route('games.show', 'kingdom-hearts-rechain-of-memories') }}">Kingdom Hearts Re:Chain of Memories</a></em></li>
                    </ul>
                    <p>
                        This collection will be separated because <em><a href="{{ route('games.show', 'kingdom-hearts-rechain-of-memories') }}">Kingdom Hearts Re:Chain of Memories</a></em> was released as a standalone title in North America, so the Japanese and North American releases will be consolidated.
                    </p>
                </div>
            </div>
        </div>
    </div>

</x-layout>
