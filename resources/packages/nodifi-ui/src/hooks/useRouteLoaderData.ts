/**
 * Temporary hook to type set the loader data hook from react-router-dom until will upgrade to v7.
 */
import { useRouteLoaderData as useRRDRouteLoaderData } from 'react-router-dom';
export const useRouteLoaderData = <T>(route: string) => useRRDRouteLoaderData(route) as T;
