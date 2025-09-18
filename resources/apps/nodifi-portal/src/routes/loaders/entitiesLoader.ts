import { clientApi } from '@nodifi/client-api';
import { QueryKeys } from '@nodifi/ui';
import { QueryClient } from '@tanstack/react-query';
import { redirect } from 'react-router-dom';
import { paths } from '../paths';

interface entitiesLoaderProps {
  queryClient: QueryClient;
  application?: string;
  structure?: string;
}

export const entitiesLoader = async ({ queryClient, application, structure }: entitiesLoaderProps) => {
  const roleTree = await queryClient.fetchQuery<App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData>({
    queryKey: QueryKeys.applications.forms.roleTree.all(application ?? ''),
    queryFn: () => clientApi.get(`applications/${application}/forms/role-tree`),
  });

  if (!structure && roleTree?.structures.at(0)?.id) {
    return redirect(paths.applications.application.entities.structure.href(application, roleTree.structures.at(0)?.id));
  }

  return null;
};
