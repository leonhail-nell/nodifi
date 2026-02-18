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
import { AddEntityDrawer, AddEntityDrawerContact } from '../Organisations/AddEntityDrawer.component';

type ApplicationBusinessLinkDrawerContainerProps = {
  open: boolean;
  onClose: () => void;
  application: string;
  businessId: string;
  defaultSearchValues?: Partial<GetApplicableEntitySchemaType>;
};

export const ApplicationBusinessLinkDrawerContainer = ({
  open,
  onClose,
  application,
  businessId,
  defaultSearchValues,
}: ApplicationBusinessLinkDrawerContainerProps) => {
  const { addNotification } = useNotifications();
  const [filters, setFilters] = useState<GetApplicableEntitySchemaType>({});

  const {
    items: applicableOrganisations,
    isPending: isLoading,
    fetchNextPage,
    hasNextPage,
    isFetchingNextPage,
  } = useGetApplicableApplicationFormOrganisationsInfinite(
    application,
    businessId,
    { abn: filters.abn, acn: filters.acn, entityName: filters.entityName, entityType: filters.entityType },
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

  const debouncedEntityName = useDebounce(filters.entityName, 800);
  const debouncedAbn = useDebounce(filters.abn, 800);
  const debouncedAcn = useDebounce(filters.acn, 800);

  const { data: orgDuplicateData } = useGetDuplicateOrganisations({
    legalName: debouncedEntityName ?? undefined,
    abn: debouncedAbn ?? undefined,
    acn: debouncedAcn ?? undefined,
  });

  const hasHardDuplicates = useMemo(
    () =>
      orgDuplicateData &&
      orgDuplicateData.length > 0 &&
      orgDuplicateData.some((v) => v.abn === filters.abn || v.acn === filters.acn),
    [filters.abn, filters.acn, orgDuplicateData]
  );

  const hasSoftDuplicates = useMemo(
    () =>
      orgDuplicateData &&
      orgDuplicateData.length > 0 &&
      orgDuplicateData.some((v) => v.name.toLocaleLowerCase() === filters.entityName?.toLocaleLowerCase()),
    [filters.entityName, orgDuplicateData]
  );

  // TODO: Update to use contact
  const handleLinkExisting = useCallback(() => {
    updateBusiness({
      application,
      business: businessId,
      // data: { organisation_id: contact.id },
    });
  }, [updateBusiness, application, businessId]);

  const handleCreateNew = useCallback(
    async (data: GetApplicableEntitySchemaType & { duplicatesChecked?: boolean }) => {
      try {
        const organisation = await createOrganisation({
          entityType: data.entityType as TypeOfNodifiEnumKindsBusiness,
          legalName: data.entityName ?? '',
          abn: data.abn,
          acn: data.acn,
          duplicatesChecked: data.duplicatesChecked,
        });
        updateBusiness(
          { application, business: businessId, data: { organisation_id: organisation.id } as never },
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
    (contact: AddEntityDrawerContact) => organisationsPaths.organisations.organisation.home.href(contact.id),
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
      hasHardDuplicates={hasHardDuplicates}
      hasSoftDuplicates={hasSoftDuplicates}
      duplicateErrorText={
        hasHardDuplicates
          ? 'Duplicate organisation record found. Unable to add contact.'
          : 'Duplicate organisation record found.'
      }
      contacts={applicableOrganisations}
      isLoading={isLoading}
      fetchNextPage={fetchNextPage}
      hasNextPage={hasNextPage}
      isFetchingNextPage={isFetchingNextPage}
      isMutating={updateBusinessIsPending}
      getEntityHref={getEntityHref}
      defaultValues={defaultSearchValues}
    />
  );
};
