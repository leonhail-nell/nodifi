import { zodResolver } from '@hookform/resolvers/zod';
import DeleteOutlined from '@mui/icons-material/DeleteOutlined';
import OpenInNew from '@mui/icons-material/OpenInNew';
import { IconButton, Stack, Tooltip, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  ActionButtons,
  ApplicationIndividualLinkDrawerContainer,
  DeleteDialog,
  EditPersonDetails,
  EditPersonDetailsSchemaType,
  EquifaxApplyPersonData,
  EquifaxEnableIntegrationDrawer,
  EquifaxPersonReportDrawer,
  EquifaxThemeProvider,
  IdInformationDefaultValues,
  LinkStatusChip,
  LinkedContactPreviewDrawer,
  Modal,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PageTitleActionButtons,
  RoleTreeEditPersonFormDefaults,
  UnsavedChangesDialog,
  editPersonDetailsSchema,
  useApplicationType,
  useCurrentUser,
  useDeleteAddress,
  useDeleteNode,
  useEquifaxIntegration,
  useModal,
  useNode,
  useNotifications,
  usePerson,
  usePersonAddresses,
  useUpdatePerson,
  useValidatedParams,
} from '@nodifi/ui';
import { generatePersonData } from '@nodifi/utils';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useNavigate } from 'react-router';

const RoleTreeEditPersonDetails = () => {
  const navigate = useNavigate();
  const { isNewCrm } = useCurrentUser();
  const { isCommercial, isIndividualForBusiness } = useApplicationType();
  const { addNotification } = useNotifications();
  const { mutate: updatePerson, isPending: updatePersonIsPending } = useUpdatePerson({
    onSuccess: () => addNotification({ severity: 'success', title: 'Saved person details' }),
    onError: () => addNotification({ severity: 'error', title: 'Failed to save person details' }),
  });
  const { mutate: deleteNode, isPending: deleteNodeIsPending } = useDeleteNode();
  const { application, structure, node: nodeId } = useValidatedParams(['application', 'structure', 'node']);
  const { data: node } = useNode(application, nodeId);
  const { data: personOccupancyHistory } = usePersonAddresses(application, node?.entity.id);
  const deleteAddress = useDeleteAddress();
  const { data: person, isSuccess, isFetching } = usePerson(application, node?.entity.id);
  const { hasEquifaxAccess, handleOpenEquifaxDrawer, showEquifaxButton } = useEquifaxIntegration(
    Modal.EquifaxPersonReportDrawer
  );
  const addresses = useMemo(() => personOccupancyHistory?.addresses, [personOccupancyHistory]);
  const [setOpen, setClose, isOpen] = useModal(Modal.GuarantorDeleteDialog);
  const [openLinkDrawer, closeLinkDrawer, isLinkDrawerOpen] = useModal(Modal.ApplicationPersonLinkDrawer);
  const [openPreviewDrawer, closePreviewDrawer, isPreviewDrawerOpen] = useModal(
    Modal.ApplicationPersonLinkedPreviewDrawer
  );

  const methods = useForm<EditPersonDetailsSchemaType>({
    defaultValues: RoleTreeEditPersonFormDefaults,
    ...(isSuccess ? { values: person } : {}),
    mode: 'onBlur',
    resolver: zodResolver(editPersonDetailsSchema),
  });

  const {
    watch,
    control,
    handleSubmit,
    trigger,
    formState: { isValid, isDirty },
  } = methods;

  const isSoleTrader = useWatch({
    control,
    name: 'personalDetails.isSoleTrader',
  });

  const { to } = useMemo(() => {
    if (isCommercial) {
      if (isSoleTrader) {
        return {
          to: paths.applications.application.commercial.discovery.roleTree.structure.node.businessDetails.href(
            application,
            structure,
            nodeId
          ),
        };
      }

      if (node?.meta?.isRootNode) {
        return {
          to: paths.applications.application.commercial.discovery.roleTree.structure.node.financialData.href(
            application,
            structure,
            nodeId
          ),
        };
      }

      return {
        to: paths.applications.application.commercial.discovery.roleTree.structure.node.income.href(
          application,
          structure,
          nodeId
        ),
      };
    }

    if (isIndividualForBusiness) {
      return {
        to: paths.applications.application.individual.guarantor.roleTree.structure.node.income.href(
          application,
          structure,
          nodeId
        ),
      };
    }

    return {
      to: paths.applications.application.business.entityStructure.roleTree.structure.node.income.href(
        application,
        structure,
        nodeId
      ),
    };
  }, [isCommercial, isIndividualForBusiness, application, structure, nodeId, isSoleTrader, node?.meta?.isRootNode]);

  const isGuarantor = useMemo(() => node?.kind.id === NodifiEnumKindsPart.Guarantor, [node]);

  const handleDeleteAddress = (occupancy?: string) => {
    if (!application || !node?.entity.id || !occupancy) {
      return addNotification({
        title: 'Application, person ID or address ID is missing',
        severity: 'error',
      });
    }

    deleteAddress.mutate(
      {
        application,
        person: node?.entity.id,
        occupancy: occupancy,
      },
      {
        onError: () => {
          addNotification({
            title: 'Address failed to delete',
            severity: 'error',
          });
        },
      }
    );
  };

  const pageActions = useMemo(() => {
    const actions: ActionButtons[] = [];

    if (showEquifaxButton) {
      actions.push({
        label: 'Equifax Reports',
        onClick: handleOpenEquifaxDrawer,
      });
    }

    return actions;
  }, [handleOpenEquifaxDrawer, showEquifaxButton]);

  const getIdInformation = useCallback(
    (data: EditPersonDetailsSchemaType): EditPersonDetailsSchemaType['idInformation'] => {
      return {
        driversLicence: {
          ...(data.idInformation.driversLicence.hasDriversLicenseInformation
            ? data.idInformation.driversLicence
            : IdInformationDefaultValues.driversLicence),
        },
        medicare: {
          ...(data.idInformation.medicare.hasMedicareInformation
            ? data.idInformation.medicare
            : IdInformationDefaultValues.medicare),
        },
        passport: {
          ...(data.idInformation.passport.hasPassportInformation
            ? data.idInformation.passport
            : IdInformationDefaultValues.passport),
        },
        proofOfAge: {
          ...(data.idInformation.proofOfAge.hasProofOfAgeInformation
            ? data.idInformation.proofOfAge
            : IdInformationDefaultValues.proofOfAge),
        },
      };
    },
    []
  );

  const [firstName, middleName, lastName, dateOfBirth, gender, driversLicenceNumber] = useWatch({
    control,
    name: [
      'personalDetails.firstName',
      'personalDetails.middleName',
      'personalDetails.lastName',
      'personalDetails.dateOfBirth',
      'personalDetails.gender',
      'idInformation.driversLicence.licenceNumber',
    ],
    disabled: !hasEquifaxAccess,
  });

  const applyReportData = useMemo<EquifaxApplyPersonData>(
    () =>
      generatePersonData(
        firstName,
        middleName,
        lastName,
        dateOfBirth,
        gender,
        driversLicenceNumber,
        addresses,
        node?.entity.id
      ),
    [addresses, dateOfBirth, driversLicenceNumber, firstName, middleName, lastName, gender, node?.entity.id]
  );

  const handleUpdate = () => {
    if (!isDirty) {
      return;
    }

    if (!application || !node?.entity.id) {
      return addNotification({
        title: 'Application or person ID is missing',
        severity: 'error',
      });
    }

    handleSubmit(
      (data) => {
        updatePerson({
          application,
          person: node?.entity.id,
          data: {
            ...data,
            idInformation: getIdInformation(data),
          },
        });
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  };

  const handleDelete = useCallback(() => {
    deleteNode(
      { application, node: node?.id },
      {
        onSuccess: () => {
          setClose();
          navigate(`../../../../`);
        },
        onError: () => addNotification({ title: 'Error deleting guarantor', severity: 'error' }),
      }
    );
  }, [deleteNode, addNotification, application, node, setClose, navigate]);

  const isLinkedToContact = person?.linkedIndividual?.id;

  const handleLinkStatusClick = useCallback(() => {
    if (isLinkedToContact) {
      openPreviewDrawer();
    } else {
      openLinkDrawer();
    }
  }, [isLinkedToContact, openPreviewDrawer, openLinkDrawer]);

  const handleUnlink = useCallback(() => {
    if (!node?.entity.id) return;

    updatePerson(
      {
        application,
        person: node.entity.id,
        data: { individualId: null },
      },
      {
        onSuccess: () => {
          addNotification({ title: 'Contact unlinked successfully', severity: 'success' });
          closePreviewDrawer();
        },
        onError: () => addNotification({ title: 'Failed to unlink contact', severity: 'error' }),
      }
    );
  }, [addNotification, application, closePreviewDrawer, node?.entity.id, updatePerson]);

  const [firstname, lastname, phone, email] = watch([
    'personalDetails.firstName',
    'personalDetails.lastName',
    'personalDetails.phone',
    'personalDetails.email',
  ]);

  const defaultSearchValues = useMemo(
    () => ({
      firstName: firstname ?? '',
      lastName: lastname ?? '',
      phone: phone ?? '',
      email: email ?? '',
    }),
    [email, firstname, lastname, phone]
  );

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <EquifaxThemeProvider>
          <PageTitle
            title={'Details'}
            endAdornment={
              <Stack direction="row" spacing={1} alignItems="center">
                {isNewCrm && (
                  <>
                    <LinkStatusChip
                      isLinked={!!isLinkedToContact}
                      linkedContactName={person?.linkedIndividual?.displayName}
                      onClick={handleLinkStatusClick}
                    />

                    {person?.linkedIndividual?.id && (
                      <Tooltip title="View Contact" placement={'top'}>
                        <IconButton
                          href={`/individuals/${person?.linkedIndividual?.id}`}
                          component={'a'}
                          target={'_blank'}
                          rel={'noopener noreferrer'}
                        >
                          <OpenInNew />
                        </IconButton>
                      </Tooltip>
                    )}
                  </>
                )}
                <PageTitleActionButtons actions={pageActions} />
              </Stack>
            }
          />
        </EquifaxThemeProvider>
      </PageHeader>

      <PageContent>
        <PageLoader isLoading={!!isFetching} />

        <UnsavedChangesDialog shouldBlock={!isValid} onBlocked={trigger} onNavigate={handleUpdate} />

        <FormProvider {...methods}>
          <EditPersonDetails addresses={addresses} onDeleteAddress={handleDeleteAddress} />
        </FormProvider>
      </PageContent>

      {hasEquifaxAccess && (
        <EquifaxPersonReportDrawer
          application={application}
          availableProducts={person?.availableReports ?? []}
          personData={applyReportData}
        />
      )}
      <EquifaxEnableIntegrationDrawer />

      {isNewCrm && (
        <>
          <ApplicationIndividualLinkDrawerContainer
            open={!!isNewCrm && isLinkDrawerOpen}
            onClose={closeLinkDrawer}
            application={application!}
            personId={person?.id ?? ''}
            defaultSearchValues={defaultSearchValues}
            canAccessNewCRM={isNewCrm}
          />
          <LinkedContactPreviewDrawer
            id={person?.linkedIndividual?.id}
            type={'individual'}
            open={!!isNewCrm && isPreviewDrawerOpen}
            onClose={closePreviewDrawer}
            onUnlink={handleUnlink}
            isUnlinking={updatePersonIsPending}
            name={person?.linkedIndividual?.displayName ?? ''}
            phone={person?.linkedIndividual?.phone ?? ''}
            email={person?.linkedIndividual?.email ?? ''}
            dateOfBirth={person?.linkedIndividual?.dateOfBirth ?? ''}
          />
        </>
      )}

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate(to),
        }}
        tertiaryAction={
          isGuarantor
            ? {
                text: 'Delete',
                onClick: setOpen,
                buttonProps: {
                  variant: 'text',
                  color: 'error',
                  startIcon: <DeleteOutlined />,
                },
              }
            : undefined
        }
      />

      <DeleteDialog
        title={'Delete Guarantor'}
        onCancel={setClose}
        onClose={setClose}
        onDelete={handleDelete}
        isLoading={deleteNodeIsPending}
        open={isOpen}
      >
        <Stack spacing={2}>
          <Typography>Are you sure you want to delete this guarantor from the application?</Typography>
        </Stack>
      </DeleteDialog>
    </PageContainer>
  );
};

export default RoleTreeEditPersonDetails;
