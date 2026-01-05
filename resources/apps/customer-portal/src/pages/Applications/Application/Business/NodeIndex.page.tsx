import { ApplicationHomeNavButton } from '@/components/Application/ApplicationHomeNavButton.component';
import { NavigationBack } from '@/components/common/NavigationBack.component';
import AttachMoney from '@mui/icons-material/AttachMoney';
import HouseOutlined from '@mui/icons-material/HouseOutlined';
import PortraitOutlined from '@mui/icons-material/PortraitOutlined';
import ReceiptOutlined from '@mui/icons-material/ReceiptOutlined';
import { Divider, Stack, Typography } from '@mui/material';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { NodifiEnumKindsPerson } from '@nodifi/types';
import {
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useApplicationType,
  useNavigation,
  useNode,
  useValidatedParams,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { useNavigate } from 'react-router';

const NodeIndex = () => {
  const navigate = useNavigate();
  const { isIndividualForBusiness } = useApplicationType();
  const { application, structure, node } = useValidatedParams(['application', 'structure', 'node']);
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () =>
      navigate(
        isIndividualForBusiness
          ? paths.applications.application.individual.guarantor.roleTree.structure.href(application, structure)
          : paths.applications.application.business.entities.structure.href(application, structure)
      ),
    navigateLabel: isIndividualForBusiness ? 'Guarantors' : 'Application',
  });
  const { data: nodeData } = useNode(application, node);

  const isPersonEntity = useMemo(() => nodeData?.entity.kind.id === NodifiEnumKindsPerson.Individual, [nodeData]);

  if (!nodeData) {
    return null;
  }

  return (
    <PageContainer disableGutters={false} size={'md'}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />}
          title={nodeData?.entity.name}
        />
      </PageHeader>

      <PageContent>
        <Stack>
          <Typography variant={'small'} fontWeight={600}>
            Application Details
          </Typography>

          {isPersonEntity ? (
            <Stack divider={<Divider />}>
              <ApplicationHomeNavButton
                icon={<PortraitOutlined />}
                label={'Personal Information'}
                to={
                  isIndividualForBusiness
                    ? paths.applications.application.individual.guarantor.roleTree.structure.node.details.person.href(
                        application,
                        structure,
                        node
                      )
                    : paths.applications.application.business.entities.structure.node.details.person.href(
                        application,
                        structure,
                        node
                      )
                }
              />

              <ApplicationHomeNavButton
                icon={<AttachMoney />}
                label={'Income'}
                to={
                  isIndividualForBusiness
                    ? paths.applications.application.individual.guarantor.roleTree.structure.node.income.person.href(
                        application,
                        structure,
                        node,
                        nodeData?.entity.id
                      )
                    : paths.applications.application.business.entities.structure.node.income.person.href(
                        application,
                        structure,
                        node,
                        nodeData?.entity.id
                      )
                }
              />

              <ApplicationHomeNavButton
                icon={<HouseOutlined />}
                label={'Assets & Liabilities'}
                to={
                  isIndividualForBusiness
                    ? paths.applications.application.individual.guarantor.roleTree.structure.node.assetsAndLiabilities.href(
                        application,
                        structure,
                        node
                      )
                    : paths.applications.application.business.entities.structure.node.assetsAndLiabilities.href(
                        application,
                        structure,
                        node
                      )
                }
              />

              <ApplicationHomeNavButton
                icon={<ReceiptOutlined />}
                label={'Expenses'}
                to={
                  isIndividualForBusiness
                    ? paths.applications.application.individual.guarantor.roleTree.structure.node.expenses.href(
                        application,
                        structure,
                        node
                      )
                    : paths.applications.application.business.entities.structure.node.expenses.href(
                        application,
                        structure,
                        node
                      )
                }
              />
            </Stack>
          ) : (
            <Stack divider={<Divider />}>
              <ApplicationHomeNavButton
                icon={<PortraitOutlined />}
                label={'Details'}
                to={
                  isIndividualForBusiness
                    ? paths.applications.application.individual.guarantor.roleTree.structure.node.details.business.href(
                        application,
                        structure,
                        node
                      )
                    : paths.applications.application.business.entities.structure.node.details.business.href(
                        application,
                        structure,
                        node
                      )
                }
              />

              <ApplicationHomeNavButton
                icon={<AttachMoney />}
                label={'Income'}
                to={
                  isIndividualForBusiness
                    ? paths.applications.application.individual.guarantor.roleTree.structure.node.income.business.href(
                        application,
                        structure,
                        node
                      )
                    : paths.applications.application.business.entities.structure.node.income.business.href(
                        application,
                        structure,
                        node
                      )
                }
              />

              <ApplicationHomeNavButton
                icon={<HouseOutlined />}
                label={'Assets & Liabilities'}
                to={
                  isIndividualForBusiness
                    ? paths.applications.application.individual.guarantor.roleTree.structure.node.assetsAndLiabilities.href(
                        application,
                        structure,
                        node
                      )
                    : paths.applications.application.business.entities.structure.node.assetsAndLiabilities.href(
                        application,
                        structure,
                        node
                      )
                }
              />
            </Stack>
          )}
        </Stack>
      </PageContent>
    </PageContainer>
  );
};

export default NodeIndex;
