/**
 * Temporary hook to type set the loader data hook from react-router-dom until will upgrade to v7.
 */
import { useRouteLoaderData as useRRDRouteLoaderData } from 'react-router';
export const useRouteLoaderData = <T>(route: string) => useRRDRouteLoaderData(route) as T;
