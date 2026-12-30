import DiscoveryShell, { SaveButton } from "@/Components/DiscoveryShell";
import { Card, Cover, EmptyState, Title } from "@/Components/Music";

export default function Index({ auth, username, results = {}, savedNames = [], error }) {
  const { artists: suggestions = [], tracks = [] } = results;

  return (
    <DiscoveryShell
      auth={auth}
      title="Discover"
      intro="Artists close to what you've been playing that aren't among your top artists."
      action={route("discover")}
      username={username}
      error={error}
    >
      {suggestions.length === 0 ? (
        <EmptyState>No suggestions yet. Listen to a few more artists and check back.</EmptyState>
      ) : (
        <ul className="grid gap-4 md:grid-cols-2">
          {suggestions.map((artist) => {
            const reason = `Because you listen to ${artist.because.join(", ")}`;

            return (
              <li key={artist.name}>
                <Card className="h-full" bodyClassName="flex items-center gap-4 p-5">
                  <Cover name={artist.name} />
                  <div className="min-w-0 flex-1">
                    <Title name={artist.name} url={artist.url} />
                    <p className="text-sm text-slate-400">{reason}</p>
                  </div>
                  <SaveButton artist={artist} reason={reason} savedNames={savedNames} />
                </Card>
              </li>
            );
          })}
        </ul>
      )}

      {tracks.length > 0 && (
        <Card title="Songs to try">
          <ul className="divide-y divide-white/5">
            {tracks.map((track) => (
              <li key={`${track.artist}-${track.name}`} className="flex items-center gap-4 py-3">
                <Cover name={track.artist} />
                {/* Song names are long, so these lines wrap instead of using the truncating Title. */}
                <div className="min-w-0 flex-1 break-words">
                  <a href={track.url} target="_blank" rel="noreferrer" className="font-medium text-white hover:underline">
                    {track.name}
                  </a>
                  <p className="text-sm text-slate-300">{track.artist}</p>
                  <p className="text-sm text-slate-400">Because you play {track.because}</p>
                </div>
                <SaveButton
                  artist={{ name: track.artist }}
                  reason={`For the song ${track.name}`}
                  savedNames={savedNames}
                />
              </li>
            ))}
          </ul>
        </Card>
      )}
    </DiscoveryShell>
  );
}
