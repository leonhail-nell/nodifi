import Add from '@mui/icons-material/Add';
import DeleteOutlined from '@mui/icons-material/DeleteOutlined';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  ActionButtons,
  DeleteDialog,
  EditScenarioEntity as EditScenarioEntityBlock,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PageTitleActionButtons,
  useDeleteScenarioEntity,
  useNotifications,
  useScenarioEntity,
} from '@nodifi/ui';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router';

const EditScenarioEntity = () => {
  const { application, scenario, entity } = useParams();
  const [open, setOpen] = useState(false);
  const notification = useNotifications();
  const navigate = useNavigate();
  const { data: scenarioEntity, isSuccess } = useScenarioEntity(application, scenario, entity, {
    throwOnError: true,
  });
  const deleteScenarioEntity = useDeleteScenarioEntity();

  const handleDeleteScenarioEntity = useCallback(() => {
    deleteScenarioEntity.mutate(
      { application, scenario, entity },
      {
        onSuccess: () =>
          navigate(paths.applications.application.commercial.scenarios.scenario.href(application, scenario)),
        onError: () => {
          notification.addNotification({
            title: 'Failed to delete scenario entity',
            severity: 'error',
          });
          setOpen(false);
        },
      }
    );
  }, [application, deleteScenarioEntity, entity, navigate, notification, scenario]);

  const pageActions = useMemo((): ActionButtons[] => {
    return [
      {
        label: 'Facility',
        onClick: () => {
          navigate(
            paths.applications.application.commercial.scenarios.scenario.entity.facilities.href(
              application,
              scenario,
              entity
            )
          );
        },
        startIcon: Add,
        variant: 'light',
      },
    ];
  }, [navigate, application, scenario, entity]);

  if (!isSuccess) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size="xl" disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={
            <NavigationBack
              label={'Back'}
              to={paths.applications.application.commercial.scenarios.scenario.href(application, scenario)}
            />
          }
          title={'Business Lending Facilities'}
          subtitle={scenarioEntity.borrower.name ?? ''}
          endAdornment={<PageTitleActionButtons actions={pageActions} />}
        />
      </PageHeader>

      <PageContent>
        <EditScenarioEntityBlock entity={scenarioEntity} />
      </PageContent>

      <PageActions
        tertiaryAction={{
          text: 'Delete',
          icon: DeleteOutlined,
          buttonProps: {
            variant: 'text',
            color: 'error',
          },
          onClick: () => setOpen(true),
        }}
      />

      <DeleteDialog
        onDelete={() => handleDeleteScenarioEntity()}
        onClose={() => setOpen(false)}
        onCancel={() => setOpen(false)}
        open={open}
        title={'Delete Business Lending Facilities?'}
        description={`Are you sure you want to delete the business lending facilities from this scenario?`}
      />
    </PageContainer>
  );
};

export default EditScenarioEntity;
