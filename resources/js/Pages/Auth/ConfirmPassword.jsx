import { Field, SubmitButton } from "@/Components/AuthForm";
import GuestLayout from "@/Layouts/GuestLayout";
import { Head, useForm } from "@inertiajs/react";

export default function ConfirmPassword() {
  const { data, setData, post, processing, errors, reset } = useForm({ password: "" });

  const submit = (e) => {
    e.preventDefault();
    post(route("password.confirm"), { onFinish: () => reset("password") });
  };

  return (
    <GuestLayout title="Confirm your password" subtitle="This is a secure area. Please confirm it's you to continue.">
      <Head title="Confirm password" />

      <form onSubmit={submit} className="space-y-5">
        <Field
          id="password"
          label="Password"
          type="password"
          autoComplete="current-password"
          autoFocus
          required
          value={data.password}
          error={errors.password}
          onChange={(value) => setData("password", value)}
        />
        <SubmitButton processing={processing}>Confirm</SubmitButton>
      </form>
    </GuestLayout>
  );
}
