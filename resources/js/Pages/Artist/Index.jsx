import { ChartPage, plays, TileGrid } from "@/Components/Music";

export default function Index({ auth, artists = [], filters = {}, error = null, hasApiKey = true }) {
  return (
    <ChartPage
      auth={auth}
      title="Top Artists"
      subtitle="Who you keep coming back to."
      action={route("artist.index")}
      filters={filters}
      error={error}
      hasApiKey={hasApiKey}
      hasResults={artists.length > 0}
      prompt="Enter a Last.fm username to view top artists."
    >
      <TileGrid
        items={artists}
        detail={(artist) =>
          artist.listeners > 0 ? `${plays(artist)} · ${artist.listeners.toLocaleString("en-US")} listeners` : plays(artist)
        }
      />
    </ChartPage>
  );
}
