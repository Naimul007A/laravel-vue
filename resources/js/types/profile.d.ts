import type { PaginationData } from './index';
export interface Profile {
    id: number;
    name: string;
    slug: string;
    profile_path: string;
    status: boolean;
    additional_data: Record<string, any>;
    created_at: string;
    updated_at: string;
}

type ProfileResponse = PaginationData<Profile>;
