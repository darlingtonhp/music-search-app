import { Field, SubmitButton } from "@/Components/AuthForm";
import GuestLayout from "@/Layouts/GuestLayout";
import { Head, useForm } from "@inertiajs/react";

export default function ResetPassword({ token, email }) {
  const { data, setData, post, processing, errors, reset } = useForm({
    token,
    email,
    password: "",
    password_confirmation: "",
  });

  const submit = (e) => {
    e.preventDefault();
    post(route("password.store"), { onFinish: () => reset("password", "password_confirmation") });
  };

  const field = (id) => ({
    id,
    required: true,
    value: data[id],
    error: errors[id],
    onChange: (value) => setData(id, value),
  });

  return (
    <GuestLayout title="Choose a new password" subtitle="Use at least 8 characters.">
      <Head title="Reset password" />

      <form onSubmit={submit} className="space-y-5">
        <Field {...field("email")} label="Email" type="email" autoComplete="username" />
        <Field {...field("password")} label="New password" type="password" autoComplete="new-password" autoFocus />
        <Field {...field("password_confirmation")} label="Confirm password" type="password" autoComplete="new-password" />

        <SubmitButton processing={processing}>Reset password</SubmitButton>
      </form>
    </GuestLayout>
  );
}
