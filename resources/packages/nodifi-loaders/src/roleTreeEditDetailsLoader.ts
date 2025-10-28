import { clientApi } from '@nodifi/client-api';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumKindsPerson } from '@nodifi/types';
import { fetchApplicationType, queryKeys } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { redirect } from 'react-router-dom';

interface RoleTreeEditDetailsLoaderProps {
  queryClient: QueryClient;
  application?: string;
  structure?: string;
  node?: string;
}

export const roleTreeEditDetailsLoader = async ({
  queryClient,
  application,
  structure,
  node,
}: RoleTreeEditDetailsLoaderProps) => {
  const { isCommercial, isIndividualForBusiness } = await fetchApplicationType({ queryClient, application });
  const nodeData = await queryClient.fetchQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData>({
    queryKey: queryKeys.applications.forms.roleTree.node.show(application ?? '', node ?? ''),
    queryFn: () => clientApi.get(`applications/${application}/forms/role-tree/${node}`),
  });

  if (nodeData?.entity.kind.id === NodifiEnumKindsPerson.Individual) {
    if (isCommercial) {
      return redirect(
        paths.applications.application.commercial.discovery.roleTree.structure.node.details.person.href(
          application,
          structure,
          node
        )
      );
    }

    if (isIndividualForBusiness) {
      return redirect(
        paths.applications.application.individual.guarantor.roleTree.structure.node.details.person.href(
          application,
          structure,
          node
        )
      );
    }

    return redirect(
      paths.applications.application.business.entityStructure.roleTree.structure.node.details.person.href(
        application,
        structure,
        node
      )
    );
  }

  if (isCommercial) {
    return redirect(
      paths.applications.application.commercial.discovery.roleTree.structure.node.details.business.href(
        application,
        structure,
        node
      )
    );
  }

  if (isIndividualForBusiness) {
    return redirect(
      paths.applications.application.individual.guarantor.roleTree.structure.node.details.business.href(
        application,
        structure,
        node
      )
    );
  }

  return redirect(
    paths.applications.application.business.entityStructure.roleTree.structure.node.details.business.href(
      application,
      structure,
      node
    )
  );
};
