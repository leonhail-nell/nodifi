import { ApplicationHomeNavButton } from '@/components/Application/ApplicationHomeNavButton.component';
import { BankStatementNavButton } from '@/components/Application/BankStatementNavButton.component';
import { NavigationBack } from '@/components/common/NavigationBack.component';
import { useCustomerBusinessApplication } from '@/hooks/useCustomerBusinessApplication';
import { useSubmitCustomerApplication } from '@/hooks/useSubmitCustomerApplication';
import InfoOutlined from '@mui/icons-material/InfoOutlined';
import { Alert, Button, Chip, Divider, Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  EntitySearchDrawer,
  LayoutGrid,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  RoleTreeDrawerProvider,
  RoleTreeListView,
  useDeleteNode,
  useNotifications,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { useNavigate } from 'react-router';

export const BusinessApplicationDefaultView = () => {
  const navigate = useNavigate();
  const { application, structure } = useValidatedParams(['application', 'structure']);
  const { addNotification } = useNotifications();
  const { mutate: deleteNode } = useDeleteNode();
  const { data: applicationData } = useCustomerBusinessApplication(application);
  const { mutate: submitApplication, isPending } = useSubmitCustomerApplication();

  const handleNodeClick = useCallback(
    (childId?: string) => {
      if (!childId) {
        console.error('Child id is required to navigate to node');
        return;
      }

      navigate(
        paths.applications.application.business.entities.structure.node.details.href(application, structure, childId)
      );
    },
    [application, navigate, structure]
  );

  const handleNodeDelete = useCallback(
    (childId?: string) => {
      if (!childId) {
        console.error('Child id is required to delete a node');
        return;
      }

      deleteNode(
        { application, node: childId },
        {
          onSuccess: () => addNotification({ title: 'Node deleted successfully', severity: 'success' }),
          onError: () => addNotification({ title: 'Error deleting node', severity: 'error' }),
        }
      );
    },
    [addNotification, application, deleteNode]
  );

  const handleStructureDelete = useCallback(
    (structureId?: string) => {
      if (!structureId || !applicationData?.roleTree.structures) {
        console.error('Missing structure id needed to delete a guarantor');
        return;
      }

      deleteNode(
        { application, node: structureId },
        {
          onSuccess: () => {
            addNotification({ title: 'Entity Structure deleted successfully', severity: 'success' });

            // Find the first structure id that is not the current structure
            const nextStructure = applicationData?.roleTree.structures.find(
              (s: App.ApplicationForms.RoleTree.Data.Responses.NodeData) => s.id !== structureId
            );

            navigate(
              nextStructure
                ? paths.applications.application.business.entities.structure.href(application, nextStructure?.id || '')
                : paths.applications.application.business.href(application)
            );
          },
          onError: () => addNotification({ title: 'Error deleting entity structure', severity: 'error' }),
        }
      );
    },
    [addNotification, application, applicationData?.roleTree.structures, deleteNode, navigate]
  );

  const formattedCreatedDate = useMemo(
    () =>
      applicationData?.createdAt
        ? new Date(applicationData.createdAt).toLocaleDateString('en-US', {
            month: 'long',
            year: 'numeric',
          })
        : null,
    [applicationData?.createdAt]
  );

  const handleSubmitApplication = () => {
    submitApplication(application, {
      onSuccess: () => {
        addNotification({
          severity: 'success',
          title: 'Application submitted successfully.',
        });
        navigate(paths.applications.href());
      },
      onError: () =>
        addNotification({
          severity: 'error',
          title: 'An error occurred while submitting your application. Please try again.',
        }),
    });
  };

  const hasBankStatementRequests = useMemo(() => {
    return applicationData?.bankStatementRequests && applicationData.bankStatementRequests.length > 0;
  }, [applicationData?.bankStatementRequests]);

  if (!applicationData) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer disableGutters={false} size={'md'}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={'Applications'} to={paths.applications.href()} />}
          title={'Application'}
          subtitle={formattedCreatedDate}
          endAdornment={
            <Stack direction={'row'} spacing={3} alignItems={'center'}>
              <Typography variant={'small'} sx={(theme) => ({ color: theme.palette.text.secondary })}>
                # {applicationData.id}
              </Typography>

              <Chip
                label={t(`clientPortal.application.status`, applicationData.status)}
                variant={'light'}
                color={'info'}
              />
            </Stack>
          }
        />
      </PageHeader>

      <PageContent spacing={2} mt={2}>
        {applicationData.factFindLocked && (
          <Alert severity={'info'} icon={<InfoOutlined fontSize={'small'} />}>
            <Stack>
              Application Locked
              <Typography color={'inherit'}>
                This application is locked and can not be edited at this time, please contact your broker if you need to
                make edits.
              </Typography>
            </Stack>
          </Alert>
        )}

        {applicationData.showFactFind && (
          <Stack spacing={2}>
            <Typography variant={'h3'}>Entities and Individuals</Typography>

            <Stack>
              <Stack direction={'row'} alignItems={'flex-start'}>
                <Typography color={'textSecondary'} variant={'body2'} sx={{ minWidth: 24 }} component={'span'}>
                  1.
                </Typography>
                <Typography color={'textSecondary'} component={'span'}>
                  <Typography color={'textSecondary'} variant={'body2'} component={'span'}>
                    Build The Ownership Tree:
                  </Typography>{' '}
                  Start by mapping out all the different entities and individuals who form the ownership tree. Any other
                  businesses not part of the ownership can be added via the + Entity function.
                </Typography>
              </Stack>
              <Stack direction={'row'} alignItems={'flex-start'}>
                <Typography color={'textSecondary'} variant={'body2'} sx={{ minWidth: 24 }} component={'span'}>
                  2.
                </Typography>
                <Typography color={'textSecondary'} component={'span'}>
                  <Typography color={'textSecondary'} variant={'body2'} component={'span'}>
                    Select an entity or business to edit:
                  </Typography>{' '}
                  Each item added to the tree has a selection of data which can be added to it. Select a row to start
                  adding details and relevant data.
                </Typography>
              </Stack>
            </Stack>

            <RoleTreeDrawerProvider application={application}>
              <RoleTreeListView
                isReadOnly={applicationData.factFindLocked}
                roleTree={applicationData.roleTree}
                partKindId={NodifiEnumKindsPart.SpecialPurposeVehicle}
                application={application}
                currentStructureId={structure}
                handleNodeClick={handleNodeClick}
                handleNodeDelete={handleNodeDelete}
                handleStructureDelete={handleStructureDelete}
              />
            </RoleTreeDrawerProvider>
          </Stack>
        )}

        {applicationData.showDocumentCollection && (
          <Stack spacing={2}>
            <Typography variant={'h3'}>Document Collection</Typography>

            <Typography color={'textSecondary'} variant={'small'}>
              Please review and upload the documentation required for the finance application.
            </Typography>

            <ApplicationHomeNavButton
              label={'Upload Documents'}
              to={paths.applications.application.business.entities.structure.documentCollection.href(
                application,
                structure
              )}
            />
          </Stack>
        )}

        {hasBankStatementRequests && (
          <Stack spacing={2}>
            <Typography variant={'h4'}>Bank Statements</Typography>

            <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} spacing={3}>
              <Stack spacing={1}>
                <Typography color={'textSecondary'} variant={'small'}>
                  As part of the application process we need to collect bank statements as supporting documents in order
                  to assess your loan application and gain a full picture of your recent finances.
                </Typography>

                <Typography color={'textSecondary'} variant={'small'}>
                  To upload your statements please select who’s statements you are uploading from the options shown.
                </Typography>

                <Typography color={'textSecondary'} variant={'small'}>
                  Bank statements are collected through our online portal with this service provided in partnership with
                  Illion Open Banking solutions at no cost to you.
                </Typography>
              </Stack>

              <Stack spacing={1} divider={<Divider />}>
                {applicationData.bankStatementRequests.map((request) => (
                  <BankStatementNavButton
                    key={request.id}
                    routePath={paths.applications.application.business.entities.structure.bankStatements.hash.href(
                      application,
                      structure,
                      request.hash
                    )}
                    bankStatementRequest={request}
                  />
                ))}
              </Stack>
            </LayoutGrid>
          </Stack>
        )}

        {!applicationData.factFindLocked && applicationData.showFactFind && (
          <Stack alignItems={'center'}>
            <Button
              variant={'contained'}
              size={'large'}
              sx={{
                width: { xs: '100%' },
                maxWidth: 420,
              }}
              onClick={handleSubmitApplication}
              loading={isPending}
            >
              Submit Application
            </Button>
          </Stack>
        )}
      </PageContent>

      <EntitySearchDrawer onSuccess={() => navigate(paths.applications.application.business.href(application))} />
    </PageContainer>
  );
};
