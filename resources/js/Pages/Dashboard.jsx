import { Card, ChartPage, plays, RankedList, StatTile } from "@/Components/Music";
import { ClockIcon, MusicalNoteIcon, RectangleStackIcon, UserIcon } from "@heroicons/react/24/outline";
import { Link } from "@inertiajs/react";

function Section({ title, href, children }) {
  return (
    <Card
      title={title}
      className="min-w-0"
      action={
        href && (
          <Link href={href} className="text-sm font-medium text-indigo-400 hover:text-indigo-300">
            View all
          </Link>
        )
      }
    >
      {children}
    </Card>
  );
}

export default function Dashboard({
  auth,
  filters = {},
  topTracks = [],
  topArtists = [],
  topAlbums = [],
  recentTracks = [],
  error = null,
  hasApiKey = true,
}) {
  const hasResults = [topTracks, topArtists, topAlbums, recentTracks].some((list) => list.length > 0);
  const query = { username: filters.username };

  return (
    <ChartPage
      auth={auth}
      title="Dashboard"
      subtitle="Your listening at a glance."
      action={route("dashboard")}
      filters={filters}
      error={error}
      hasApiKey={hasApiKey}
      hasResults={hasResults}
      prompt="Enter a Last.fm username to view top tracks, artists, albums, and recent plays."
    >
      <div className="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        <StatTile icon={UserIcon} value={topArtists[0]?.name ?? "-"} label="Most played artist" href={route("artist.index", query)} linkText="All artists" />
        <StatTile icon={MusicalNoteIcon} value={topTracks[0]?.name ?? "-"} label="Most played track" href={route("track.index", query)} linkText="All tracks" />
        <StatTile icon={RectangleStackIcon} value={topAlbums[0]?.name ?? "-"} label="Most played album" href={route("album.index", query)} linkText="All albums" />
        <StatTile icon={ClockIcon} value={recentTracks[0]?.name ?? "-"} label={recentTracks[0]?.now_playing ? "Now playing" : "Last played"} href={route("insights", query)} linkText="Your insights" />
      </div>

      <div className="grid gap-6 xl:grid-cols-2">
        <Section title="Top Tracks" href={route("track.index", query)}>
          <RankedList items={topTracks} detail={(track) => track.artist ?? "Unknown artist"} aside={plays} />
        </Section>
        <Section title="Top Artists" href={route("artist.index", query)}>
          <RankedList items={topArtists} aside={plays} />
        </Section>
        <Section title="Top Albums" href={route("album.index", query)}>
          <RankedList items={topAlbums} detail={(album) => album.artist ?? "Unknown artist"} aside={plays} />
        </Section>
        <Section title="Recently played">
          <RankedList
            items={recentTracks}
            detail={(track) => track.artist ?? "Unknown artist"}
            aside={(track) => (track.now_playing ? "Now playing" : track.played_at)}
          />
        </Section>
      </div>
    </ChartPage>
  );
}
