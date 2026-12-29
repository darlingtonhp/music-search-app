import { AuthLink, Field, Notice, SubmitButton } from "@/Components/AuthForm";
import GuestLayout from "@/Layouts/GuestLayout";
import { Head, useForm } from "@inertiajs/react";

export default function ForgotPassword({ status }) {
  const { data, setData, post, processing, errors } = useForm({ email: "" });

  const submit = (e) => {
    e.preventDefault();
    post(route("password.email"));
  };

  return (
    <GuestLayout title="Forgot your password?" subtitle="Enter your email and we'll send you a link to choose a new one.">
      <Head title="Forgot password" />

      {status && <Notice>{status}</Notice>}

      <form onSubmit={submit} className="space-y-5">
        <Field
          id="email"
          label="Email"
          type="email"
          placeholder="you@example.com"
          autoComplete="username"
          autoFocus
          required
          value={data.email}
          error={errors.email}
          onChange={(value) => setData("email", value)}
        />
        <SubmitButton processing={processing}>Email me a reset link</SubmitButton>
      </form>

      <p className="mt-8 text-center text-sm">
        <AuthLink href={route("login")}>Back to log in</AuthLink>
      </p>
    </GuestLayout>
  );
}
