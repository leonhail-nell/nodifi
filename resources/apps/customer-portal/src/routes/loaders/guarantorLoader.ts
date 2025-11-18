import { clientApi } from '@nodifi/client-api';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { queryKeys } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { redirect } from 'react-router-dom';

interface GuarantorLoaderProps {
  queryClient: QueryClient;
  application?: string;
  structure?: string;
}

export const guarantorLoader = async ({ queryClient, application, structure }: GuarantorLoaderProps) => {
  const roleTree = await queryClient.fetchQuery<App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData>({
    queryKey: queryKeys.applications.forms.roleTree.guarantors.all(application ?? ''),
    queryFn: () => clientApi.get(`applications/${application}/forms/role-tree/guarantor`),
  });

  if (structure) {
    return redirect(
      paths.applications.application.individual.guarantor.roleTree.structure.href(application, structure)
    );
  }

  if (roleTree?.structures.at(0)?.id) {
    return redirect(
      paths.applications.application.individual.guarantor.roleTree.structure.href(
        application,
        roleTree.structures.at(0)?.id
      )
    );
  }

  return redirect(paths.applications.application.individual.guarantor.noGuarantor.href(application));
};
