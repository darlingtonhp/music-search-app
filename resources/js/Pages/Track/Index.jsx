import { Card, ChartPage, plays, RankedList } from "@/Components/Music";

export default function Index({ auth, tracks = [], filters = {}, error = null, hasApiKey = true }) {
  return (
    <ChartPage
      auth={auth}
      title="Top Tracks"
      subtitle="The songs you play the most."
      action={route("track.index")}
      filters={filters}
      error={error}
      hasApiKey={hasApiKey}
      hasResults={tracks.length > 0}
      prompt="Enter a Last.fm username to view top tracks."
    >
      <Card>
        <RankedList
          items={tracks}
          detail={(track) => [track.artist, track.album].filter(Boolean).join(" · ")}
          aside={plays}
          showPlaysBar
        />
      </Card>
    </ChartPage>
  );
}
