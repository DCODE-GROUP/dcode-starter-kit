export interface DcodeUser {
  first_name?: string;
  middle_name?: string;
  last_name?: string;
  email: string;
  timezone?: string | null;
}

export interface ResetPasswordPageProps {
  token: string;
  email?: string;
}
