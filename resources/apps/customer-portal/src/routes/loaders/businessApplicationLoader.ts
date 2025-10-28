import { clientApi } from '@nodifi/client-api';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { redirect } from 'react-router-dom';
import { ApplicationLoaderProps } from './applicationLoader';

const fetchRoleTreeStructure = async ({ queryClient, application }: ApplicationLoaderProps) => {
  const roleTree = await queryClient.fetchQuery<App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData>({
    queryKey: ['applications', application, 'forms', 'role-tree'],
    queryFn: () => clientApi.get(`applications/${application}/forms/role-tree`),
  });

  return {
    primaryStructure: roleTree?.structures?.at(0) ?? null,
  };
};

export const businessApplicationLoader = async ({ application, queryClient }: ApplicationLoaderProps) => {
  const { primaryStructure } = await fetchRoleTreeStructure({ queryClient, application });

  if (!application) {
    throw new Error('Application parameter is required');
  }

  if (primaryStructure) {
    return redirect(paths.applications.application.business.entities.structure.href(application, primaryStructure.id));
  }

  throw new Error(`Business application must have at least one structure: ${application}`);
};
