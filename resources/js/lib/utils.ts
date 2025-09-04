import { InertiaLinkProps } from '@inertiajs/vue3';
import { clsx, type ClassValue } from 'clsx';
import { twMerge } from 'tailwind-merge';

export function cn(...inputs: ClassValue[]) {
    return twMerge(clsx(inputs));
}

export function urlIsActive(urlToCheck: NonNullable<InertiaLinkProps['href']>, currentUrl: string) {
    return toUrl(urlToCheck) === currentUrl;
}

export function toUrl(href: NonNullable<InertiaLinkProps['href']>) {
    return typeof href === 'string' ? href : href?.url;
}

export function getParams(value: any): any {
    const isPlainObject = (val: unknown): val is Record<string, unknown> => {
        return Object.prototype.toString.call(val) === '[object Object]';
    };

    const clean = (input: any): any => {
        if (!isPlainObject(input)) return input;

        const output: Record<string, any> = {};
        Object.keys(input).forEach((key) => {
            const current = (input as Record<string, any>)[key];

            // Drop null/undefined and empty string values
            if (current === null || current == "null" || current === undefined || current === "") {
                return;
            }

            // Recurse for nested objects
            if (isPlainObject(current)) {
                const nested = clean(current);
                // Only assign if nested still has keys after cleaning
                if (isPlainObject(nested) && Object.keys(nested).length === 0) {
                    return;
                }
                output[key] = nested;
                return;
            }

            // Preserve booleans, numbers, arrays, and non-empty strings
            output[key] = current;
        });

        return output;
    };

    return clean({ ...value });
}

export function getBasePath(url: string) {
    return url.split('?')[0];
}
