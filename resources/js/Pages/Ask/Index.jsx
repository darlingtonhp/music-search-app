import { Notice } from "@/Components/AuthForm";
import { SaveButton } from "@/Components/DiscoveryShell";
import { BUTTON_CLASS, Card, Cover, EmptyState, Title } from "@/Components/Music";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head, useForm } from "@inertiajs/react";

const EXAMPLES = [
  "Something calm and instrumental for studying",
  "Like my favourites, but from outside the US and UK",
  "High-energy music for a morning run",
];

export default function Index({ auth, ready, prompt = "", suggestions = null, profile = null, savedNames = [], error }) {
  const form = useForm({ prompt });
  const taste = useForm({});

  const submit = (e) => {
    e.preventDefault();
    form.post(route("ask.store"), { preserveScroll: true });
  };

  return (
    <AuthenticatedLayout user={auth.user} title="Ask AI" subtitle="Describe what you're in the mood for.">
      <Head title="Ask AI" />

      {!ready && <Notice tone="error">Add ANTHROPIC_API_KEY and LASTFM_API_KEY to your .env file to use AI features.</Notice>}
      {error && <Notice tone="error">{error}</Notice>}
      {form.errors.prompt && <Notice tone="error">{form.errors.prompt}</Notice>}

      <Card>
        <form onSubmit={submit} className="space-y-3">
          <textarea
            aria-label="What would you like to hear?"
            placeholder="What would you like to hear?"
            value={form.data.prompt}
            onChange={(e) => form.setData("prompt", e.target.value)}
            maxLength={300}
            rows={2}
            required
            className="w-full rounded-md border-slate-700 bg-slate-950 text-white placeholder:text-slate-500 focus:border-indigo-500 focus:ring-indigo-500"
          />
          <div className="flex flex-wrap gap-2">
            {EXAMPLES.map((example) => (
              <button
                key={example}
                type="button"
                onClick={() => form.setData("prompt", example)}
                className="rounded-full bg-slate-800 px-3 py-1 text-xs text-slate-300 hover:bg-slate-700"
              >
                {example}
              </button>
            ))}
          </div>
          <div className="flex flex-wrap items-center gap-3">
            <button type="submit" disabled={form.processing} className={`${BUTTON_CLASS} disabled:opacity-60`}>
              {form.processing ? "Thinking... this can take a minute" : "Get suggestions"}
            </button>
            <p className="text-xs text-slate-500">
              Your request and top artists are sent to Anthropic's Claude. Your name and email are not.
            </p>
          </div>
        </form>
      </Card>

      {suggestions?.length === 0 && <EmptyState>Nothing new matched that. Try describing it another way.</EmptyState>}

      {suggestions?.length > 0 && (
        <ul className="grid gap-4 md:grid-cols-2">
          {suggestions.map((artist) => (
            <li key={artist.name}>
              <Card className="h-full" bodyClassName="flex items-start gap-4 p-5">
                <Cover name={artist.name} />
                <div className="min-w-0 flex-1">
                  <Title name={artist.name} url={artist.url} />
                  <p className="mt-1 text-sm text-slate-400">{artist.reason}</p>
                  <p className="mt-1 text-sm text-slate-500">Start with: {artist.startWith}</p>
                </div>
                <SaveButton artist={artist} reason={artist.reason} savedNames={savedNames} />
              </Card>
            </li>
          ))}
        </ul>
      )}

      <Card title="Your taste profile">
        {profile ? (
          <div className="space-y-3">
            <p className="text-lg font-bold text-slate-200">{profile.headline}</p>
            <p>{profile.summary}</p>
            <ul className="flex flex-wrap gap-2">
              {profile.themes.map((theme) => (
                <li key={theme} className="rounded-full bg-indigo-900 px-3 py-1 text-xs text-white">
                  {theme}
                </li>
              ))}
            </ul>
            <p className="text-sm text-slate-400">Try next: {profile.try_next}</p>
          </div>
        ) : (
          <div className="space-y-3">
            <p className="text-sm text-slate-400">A short written portrait of what you listen to.</p>
            <button
              type="button"
              disabled={taste.processing}
              onClick={() => taste.post(route("ask.profile"), { preserveScroll: true })}
              className={`${BUTTON_CLASS} disabled:opacity-60`}
            >
              {taste.processing ? "Writing..." : "Describe my taste"}
            </button>
          </div>
        )}
      </Card>
    </AuthenticatedLayout>
  );
}
