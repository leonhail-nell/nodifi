import { clientApi } from '@nodifi/client-api';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { queryKeys } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { redirect } from 'react-router-dom';

interface EntityStructureLoaderProps {
  queryClient: QueryClient;
  application?: string;
  structure?: string;
}

export const entityStructureLoader = async ({ queryClient, application, structure }: EntityStructureLoaderProps) => {
  const roleTree = await queryClient.fetchQuery<App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData>({
    queryKey: queryKeys.applications.forms.roleTree.all(application ?? ''),
    queryFn: () => clientApi.get(`applications/${application}/forms/role-tree`),
  });

  if (structure) {
    return redirect(
      paths.applications.application.business.entityStructure.roleTree.structure.href(application, structure)
    );
  }

  if (roleTree?.structures.at(0)?.id) {
    return redirect(
      paths.applications.application.business.entityStructure.roleTree.structure.href(
        application,
        roleTree.structures.at(0)?.id
      )
    );
  }

  return redirect(paths.applications.application.business.entityStructure.addPrimaryBorrower.href(application));
};
