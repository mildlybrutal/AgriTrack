import type { SVGAttributes } from 'react';

export default function AppLogoIcon(props: SVGAttributes<SVGElement>) {
    return (
        <svg {...props} viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path
                d="M12 3v18M12 12c-4.5 0-7-2.5-7-7 4.5 0 7 2.5 7 7ZM12 12c4.5 0 7-2.5 7-7-4.5 0-7 2.5-7 7ZM12 18c-3.5 0-5.5-1.8-5.5-5.5C10 12.5 12 14.3 12 18ZM12 18c3.5 0 5.5-1.8 5.5-5.5C14 12.5 12 14.3 12 18Z"
                stroke="currentColor"
                strokeLinecap="round"
                strokeLinejoin="round"
                strokeWidth="1.8"
            />
        </svg>
    );
}
