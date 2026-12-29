import { AuthLink, Field, GoogleSignIn, SubmitButton } from "@/Components/AuthForm";
import GuestLayout from "@/Layouts/GuestLayout";
import { Head, useForm } from "@inertiajs/react";

export default function Register() {
  const { data, setData, post, processing, errors, reset } = useForm({
    name: "",
    email: "",
    password: "",
    password_confirmation: "",
  });

  const submit = (e) => {
    e.preventDefault();
    post(route("register"), { onFinish: () => reset("password", "password_confirmation") });
  };

  const field = (id) => ({
    id,
    required: true,
    value: data[id],
    error: errors[id],
    onChange: (value) => setData(id, value),
  });

  return (
    <GuestLayout title="Create your account" subtitle="Start finding your next favourite artist.">
      <Head title="Register" />

      <form onSubmit={submit} className="space-y-5">
        <Field {...field("name")} label="Name" autoComplete="name" autoFocus />
        <Field {...field("email")} label="Email" type="email" placeholder="you@example.com" autoComplete="username" />
        <Field {...field("password")} label="Password" type="password" placeholder="At least 8 characters" autoComplete="new-password" />
        <Field {...field("password_confirmation")} label="Confirm password" type="password" autoComplete="new-password" />

        <SubmitButton processing={processing}>Create account</SubmitButton>
      </form>

      <GoogleSignIn />

      <p className="mt-8 text-center text-sm text-slate-400">
        Already registered? <AuthLink href={route("login")}>Log in</AuthLink>
      </p>
    </GuestLayout>
  );
}
