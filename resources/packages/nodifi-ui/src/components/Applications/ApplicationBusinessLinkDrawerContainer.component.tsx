import { organisations as organisationsPaths } from '@nodifi/paths/shared/organisations.paths';
import { TypeOfNodifiEnumKindsBusiness } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import {
  useCreateOrganisation,
  useDebounce,
  useGetApplicableApplicationFormOrganisationsInfinite,
  useGetDuplicateOrganisations,
  useUpdateBusiness,
} from '../../hooks';
import { useNotifications } from '../../providers';
import { GetApplicableEntitySchemaType } from '../../schemas/GetApplicableEntity.schema';
import { AddEntityDrawer } from '../Organisations/AddEntityDrawer.component';

type ApplicationBusinessLinkDrawerContainerProps = {
  open: boolean;
  onClose: () => void;
  application: string;
  businessId: string;
  defaultSearchValues?: Partial<GetApplicableEntitySchemaType>;
  canAccessNewCRM?: boolean;
};

export const ApplicationBusinessLinkDrawerContainer = ({
  open,
  onClose,
  application,
  businessId,
  defaultSearchValues,
  canAccessNewCRM = false,
}: ApplicationBusinessLinkDrawerContainerProps) => {
  const { addNotification } = useNotifications();
  const [filters, setFilters] = useState<GetApplicableEntitySchemaType>(defaultSearchValues ?? {});
  const debouncedFilters = useDebounce(filters, 400);

  const {
    items: applicableOrganisations,
    isPending: isLoading,
    fetchNextPage,
    hasNextPage,
    isFetchingNextPage,
  } = useGetApplicableApplicationFormOrganisationsInfinite(
    application,
    businessId,
    {
      abn: debouncedFilters.abn,
      acn: debouncedFilters.acn,
      entityName: debouncedFilters.entityName,
      entityType: debouncedFilters.entityType,
      trustType: debouncedFilters.trustType,
    },
    open,
    50
  );

  const { mutate: updateBusiness, isPending: updateBusinessIsPending } = useUpdateBusiness({
    onSuccess: () => {
      addNotification({ severity: 'success', title: 'Contact linked successfully' });
      onClose();
    },
    onError: () => {
      addNotification({ severity: 'error', title: 'Failed to link contact' });
    },
  });

  const { mutateAsync: createOrganisation, isPending: isCreatingOrganisation } = useCreateOrganisation();

  const handleSearchChange = useCallback((searchFilters: GetApplicableEntitySchemaType) => {
    setFilters(searchFilters);
  }, []);

  const { data: orgDuplicateData } = useGetDuplicateOrganisations({
    legalName: debouncedFilters.entityName ?? undefined,
    abn: debouncedFilters.abn ?? undefined,
    acn: debouncedFilters.acn ?? undefined,
  });

  const hasHardDuplicates = useMemo(
    () => orgDuplicateData && orgDuplicateData.length > 0 && orgDuplicateData.some((v) => v.isStrict),
    [orgDuplicateData]
  );

  const hasSoftDuplicates = useMemo(
    () => orgDuplicateData && orgDuplicateData.length > 0 && !hasHardDuplicates,
    [orgDuplicateData, hasHardDuplicates]
  );

  const isCreateDisabled = useMemo(() => !defaultSearchValues?.entityName, [defaultSearchValues?.entityName]);

  const errorText = useMemo(() => {
    if (hasHardDuplicates) {
      return 'Duplicate organisation record found. Unable to add contact.';
    }
    if (hasSoftDuplicates) {
      return 'Duplicate organisation record found.';
    }
    return undefined;
  }, [hasHardDuplicates, hasSoftDuplicates]);

  const handleLinkExisting = useCallback(
    (contact: App.Data.ApplicableEntityData) => {
      updateBusiness({
        application,
        business: businessId,
        data: { organisationId: contact.id },
      });
    },
    [updateBusiness, application, businessId]
  );

  const handleCreateNew = useCallback(
    async (data: GetApplicableEntitySchemaType & { duplicatesChecked?: boolean }) => {
      try {
        const organisation = await createOrganisation({
          entityType: data.entityType as TypeOfNodifiEnumKindsBusiness,
          legalName: data.entityName ?? '',
          abn: data.abn,
          acn: data.acn,
          trustType: data.trustType,
          duplicatesChecked: true,
        });
        updateBusiness(
          { application, business: businessId, data: { organisationId: organisation.id } },
          {
            onSuccess: () => {
              addNotification({ severity: 'success', title: 'Contact created and linked successfully' });
              onClose();
            },
            onError: () => {
              addNotification({
                severity: 'error',
                title: 'Organisation created but failed to link contact',
              });
            },
          }
        );
      } catch {
        addNotification({ severity: 'error', title: 'Failed to create organisation' });
      }
    },
    [createOrganisation, updateBusiness, application, businessId, addNotification, onClose]
  );

  const getEntityHref = useCallback(
    (contact: App.Data.ApplicableEntityData) => organisationsPaths.organisations.organisation.home.href(contact.id),
    []
  );

  return (
    <AddEntityDrawer
      open={open}
      title={'Link to Contact'}
      onClose={onClose}
      onSearchChange={handleSearchChange}
      onLinkExisting={handleLinkExisting}
      onCreateNew={handleCreateNew}
      isCreating={isCreatingOrganisation}
      isCreateDisabled={isCreateDisabled}
      hasHardDuplicates={hasHardDuplicates}
      errorText={errorText}
      contacts={applicableOrganisations}
      isLoading={isLoading}
      fetchNextPage={fetchNextPage}
      hasNextPage={hasNextPage}
      isFetchingNextPage={isFetchingNextPage}
      isMutating={updateBusinessIsPending}
      getEntityHref={getEntityHref}
      defaultValues={defaultSearchValues}
      useNewCRM={canAccessNewCRM}
    />
  );
};
