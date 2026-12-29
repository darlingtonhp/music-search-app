import { Card } from '@/Components/Music';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import DeleteUserForm from './Partials/DeleteUserForm';
import UpdatePasswordForm from './Partials/UpdatePasswordForm';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm';
import { Head } from '@inertiajs/react';

export default function Edit({ auth, mustVerifyEmail, status }) {
    return (
        <AuthenticatedLayout user={auth.user} title="Profile" subtitle="Your account and Last.fm username.">
            <Head title="Profile" />

            <Card bodyClassName="p-5 sm:p-8">
                <UpdateProfileInformationForm mustVerifyEmail={mustVerifyEmail} status={status} className="max-w-xl" />
            </Card>

            <Card bodyClassName="p-5 sm:p-8">
                <UpdatePasswordForm className="max-w-xl" />
            </Card>

            <Card bodyClassName="p-5 sm:p-8">
                <DeleteUserForm className="max-w-xl" />
            </Card>
        </AuthenticatedLayout>
    );
}
