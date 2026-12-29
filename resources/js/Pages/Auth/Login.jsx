import { AuthLink, Field, GoogleSignIn, Notice, SubmitButton } from "@/Components/AuthForm";
import Checkbox from "@/Components/Checkbox";
import GuestLayout from "@/Layouts/GuestLayout";
import { Head, useForm } from "@inertiajs/react";

export default function Login({ status, error, canResetPassword, canLoginWithGoogle }) {
  const { data, setData, post, processing, errors, reset } = useForm({
    email: "",
    password: "",
    remember: false,
  });

  const submit = (e) => {
    e.preventDefault();
    post(route("login"), { onFinish: () => reset("password") });
  };

  return (
    <GuestLayout title="Welcome back" subtitle="Log in to pick up where you left off.">
      <Head title="Log in" />

      {status && <Notice>{status}</Notice>}
      {error && <Notice tone="error">{error}</Notice>}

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
        <Field
          id="password"
          label="Password"
          type="password"
          autoComplete="current-password"
          required
          value={data.password}
          error={errors.password}
          onChange={(value) => setData("password", value)}
          aside={canResetPassword && <AuthLink href={route("password.request")}>Forgot password?</AuthLink>}
        />

        <label className="flex items-center gap-2 text-sm">
          <Checkbox name="remember" checked={data.remember} onChange={(e) => setData("remember", e.target.checked)} />
          Remember me
        </label>

        <SubmitButton processing={processing}>Log in</SubmitButton>
      </form>

      {canLoginWithGoogle && <GoogleSignIn />}

      <p className="mt-8 text-center text-sm text-slate-400">
        New here? <AuthLink href={route("register")}>Create an account</AuthLink>
      </p>
    </GuestLayout>
  );
}
