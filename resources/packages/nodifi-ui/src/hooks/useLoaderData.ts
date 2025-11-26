/**
 * Temporary hook to type set the loader data hook from react-router-dom until will upgrade to v7.
 */
import { useLoaderData as useRRDLoaderData } from 'react-router';
export const useLoaderData = <T>() => useRRDLoaderData() as T;
