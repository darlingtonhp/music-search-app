import { Link } from "@inertiajs/react";

export default function Brand() {
  return (
    <Link href="/" className="flex items-center gap-3 rounded-md focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
      <span className="flex h-10 w-10 items-center justify-center gap-1 rounded-md bg-indigo-500">
        {["h-3", "h-5", "h-4", "h-2"].map((height) => (
          <span key={height} className={`w-1 rounded-full bg-white ${height}`} />
        ))}
      </span>
      <span className="text-lg font-semibold text-white">Music Search</span>
    </Link>
  );
}
