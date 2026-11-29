export type BoardRole = 'owner' | 'member';

export type BoardSummary = {
    id: number;
    name: string;
    members_count: number;
    cards_count: number;
    role: BoardRole;
};

export type BoardMember = {
    id: number;
    name: string;
    email: string;
    role: BoardRole;
};

export type CardComment = {
    id: number;
    body: string;
    created_at: string | null;
    user: {
        id: number;
        name: string;
    };
};

export type BoardCard = {
    id: number;
    column_id: number;
    title: string;
    description: string | null;
    deadline: string | null;
    position: number;
    comments: CardComment[];
};

export type BoardColumn = {
    id: number;
    name: string;
    position: number;
    cards: BoardCard[];
};

export type BoardDetail = {
    id: number;
    name: string;
    can: {
        manage: boolean;
    };
    members: BoardMember[];
    columns: BoardColumn[];
};

export type CardChangeEvent = {
    added?: {
        element: BoardCard;
        newIndex: number;
    };
    moved?: {
        element: BoardCard;
        oldIndex: number;
        newIndex: number;
    };
    removed?: {
        element: BoardCard;
        oldIndex: number;
    };
};
