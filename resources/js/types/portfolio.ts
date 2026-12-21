export type Project = {
    id: number;
    title: string;
    description: string | null;
    category: string | null;
    project_url: string | null;
    image_url: string | null;
    created_at: string;
    updated_at: string;
};

export type ContactMessage = {
    id: number;
    name: string;
    email: string;
    subject: string | null;
    message: string;
    read_at: string | null;
    created_at: string;
};
