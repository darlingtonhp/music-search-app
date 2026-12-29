import { Notice } from "@/Components/AuthForm";
import { BUTTON_CLASS, SearchForm } from "@/Components/Music";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head, router } from "@inertiajs/react";

export function SaveButton({ artist, reason, savedNames }) {
  const saved = savedNames.some((name) => name.toLowerCase() === artist.name.toLowerCase());

  return (
    <button
      type="button"
      disabled={saved}
      onClick={() =>
        router.post(
          route("listen-list.store"),
          { name: artist.name, url: artist.url, reason: reason.slice(0, 255) },
          { preserveScroll: true },
        )
      }
      className={`shrink-0 ${BUTTON_CLASS} !py-1.5 disabled:bg-slate-800 disabled:text-slate-400`}
    >
      {saved ? "Saved" : "Save"}
    </button>
  );
}

export default function DiscoveryShell({ auth, title, intro, action, username, error, children }) {
  return (
    <AuthenticatedLayout user={auth.user} title={title} subtitle={intro}>
      <Head title={title} />

      <SearchForm action={action} username={username} />

      {error && <Notice tone="error">{error}</Notice>}

      {username !== "" && !error && children}
    </AuthenticatedLayout>
  );
}
