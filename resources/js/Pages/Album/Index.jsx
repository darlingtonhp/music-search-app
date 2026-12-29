import { ChartPage, plays, TileGrid } from "@/Components/Music";

export default function Index({ auth, albums = [], filters = {}, error = null, hasApiKey = true }) {
  return (
    <ChartPage
      auth={auth}
      title="Top Albums"
      subtitle="The records you've had on repeat."
      action={route("album.index")}
      filters={filters}
      error={error}
      hasApiKey={hasApiKey}
      hasResults={albums.length > 0}
      prompt="Enter a Last.fm username to view top albums."
    >
      <TileGrid items={albums} detail={(album) => [album.artist, plays(album)].filter(Boolean).join(" · ")} />
    </ChartPage>
  );
}
