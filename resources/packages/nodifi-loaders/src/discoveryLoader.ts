import { clientApi } from '@nodifi/client-api';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { queryKeys } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { redirect } from 'react-router-dom';

interface DiscoveryLoaderProps {
  queryClient: QueryClient;
  application?: string;
  structure?: string;
}

export const discoveryLoader = async ({ queryClient, application, structure }: DiscoveryLoaderProps) => {
  const roleTree = await queryClient.fetchQuery<App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData>({
    queryKey: queryKeys.applications.forms.roleTree.all(application ?? ''),
    queryFn: () => clientApi.get(`applications/${application}/forms/role-tree`),
  });

  if (structure) {
    return redirect(
      paths.applications.application.commercial.discovery.roleTree.structure.href(application, structure)
    );
  }

  if (roleTree?.structures.at(0)?.id) {
    return redirect(
      paths.applications.application.commercial.discovery.roleTree.structure.href(
        application,
        roleTree.structures.at(0)?.id
      )
    );
  }

  return redirect(paths.applications.application.commercial.discovery.noPrimaryEntity.href(application));
};
