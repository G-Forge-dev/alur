const dateFormatter = new Intl.DateTimeFormat('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
});

const dateTimeFormatter = new Intl.DateTimeFormat('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
});

function localDateString(date: Date): string {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');

    return `${year}-${month}-${day}`;
}

export function formatDate(value: string): string {
    return dateFormatter.format(new Date(`${value}T00:00:00`));
}

export function formatDateTime(value: string | null): string {
    return value ? dateTimeFormatter.format(new Date(value)) : '';
}

export function isOverdue(deadline: string | null): boolean {
    return deadline !== null && deadline < localDateString(new Date());
}
