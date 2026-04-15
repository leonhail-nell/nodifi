import { clientApi } from '@nodifi/client-api';
import { afxPaths as paths } from '@nodifi/paths/apps/afx.paths';
import { NodifiEnumKindsPerson } from '@nodifi/types';
import { fetchApplicationType, queryKeys } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { redirect } from 'react-router';

interface BusinessIncomeLoaderProps {
  queryClient: QueryClient;
  application?: string;
  structure?: string;
  node?: string;
}

export const businessIncomeLoader = async ({
  queryClient,
  application,
  structure,
  node,
}: BusinessIncomeLoaderProps) => {
  const { isIndividualForBusiness } = await fetchApplicationType({ queryClient, application });
  const nodeData = await queryClient.fetchQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData>({
    queryKey: queryKeys.applications.forms.roleTree.node.show(application ?? '', node ?? ''),
    queryFn: () => clientApi.get(`applications/${application}/forms/role-tree/${node}`),
  });

  if (nodeData?.entity.kind.id === NodifiEnumKindsPerson.Individual) {
    if (isIndividualForBusiness) {
      return redirect(
        paths.applications.application.individual.guarantor.roleTree.structure.node.income.person.href(
          application,
          structure,
          node,
          nodeData.entity.id
        )
      );
    }

    return redirect(
      paths.applications.application.business.entityStructure.roleTree.structure.node.income.person.href(
        application,
        structure,
        node,
        nodeData.entity.id
      )
    );
  }

  if (isIndividualForBusiness) {
    return redirect(
      paths.applications.application.individual.guarantor.roleTree.structure.node.income.business.href(
        application,
        structure,
        node
      )
    );
  }

  return redirect(
    paths.applications.application.business.entityStructure.roleTree.structure.node.income.business.href(
      application,
      structure,
      node
    )
  );
};
