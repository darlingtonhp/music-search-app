import { LINK_CLASS, Notice, SubmitButton } from "@/Components/AuthForm";
import GuestLayout from "@/Layouts/GuestLayout";
import { Head, Link, useForm } from "@inertiajs/react";

export default function VerifyEmail({ status }) {
  const { post, processing } = useForm({});

  const submit = (e) => {
    e.preventDefault();
    post(route("verification.send"));
  };

  return (
    <GuestLayout title="Check your email" subtitle="Click the link we sent you to verify your address. Didn't get it? We can send another.">
      <Head title="Email verification" />

      {status === "verification-link-sent" && <Notice>A new verification link is on its way.</Notice>}

      <form onSubmit={submit}>
        <SubmitButton processing={processing}>Resend verification email</SubmitButton>
      </form>

      <p className="mt-8 text-center text-sm">
        <Link href={route("logout")} method="post" as="button" className={LINK_CLASS}>
          Log out
        </Link>
      </p>
    </GuestLayout>
  );
}
