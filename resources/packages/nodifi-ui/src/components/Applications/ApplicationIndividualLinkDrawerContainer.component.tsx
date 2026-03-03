import { individuals as individualsPaths } from '@nodifi/paths/shared/individuals.paths';
import { CrmEnumsEntityType } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import {
  useCreateIndividual,
  useDebounce,
  useGetApplicableApplicationFormIndividualsInfinite,
  useGetDuplicateIndividuals,
  useUpdatePerson,
} from '../../hooks';
import { useNotifications } from '../../providers';
import { GetApplicableEntitySchemaType } from '../../schemas/GetApplicableEntity.schema';
import { AddEntityDrawer } from '../Organisations/AddEntityDrawer.component';

type ApplicationIndividualLinkDrawerContainerProps = {
  open: boolean;
  onClose: () => void;
  application: string;
  personId: string;
  defaultSearchValues?: Partial<GetApplicableEntitySchemaType>;
  canAccessNewCRM?: boolean;
};

export const ApplicationIndividualLinkDrawerContainer = ({
  open,
  onClose,
  application,
  personId,
  defaultSearchValues,
  canAccessNewCRM = false,
}: ApplicationIndividualLinkDrawerContainerProps) => {
  const { addNotification } = useNotifications();
  const [filters, setFilters] = useState<GetApplicableEntitySchemaType>(defaultSearchValues ?? {});
  const debouncedFilters = useDebounce(filters, 400);

  const {
    items: applicableContacts,
    isPending: isLoading,
    fetchNextPage,
    hasNextPage,
    isFetchingNextPage,
  } = useGetApplicableApplicationFormIndividualsInfinite(
    application,
    personId,
    {
      firstName: debouncedFilters.firstName,
      lastName: debouncedFilters.lastName,
      phone: debouncedFilters.phone,
      email: debouncedFilters.email,
    },
    open,
    50
  );

  const { mutate: updatePerson, isPending: updatePersonIsPending } = useUpdatePerson({
    onSuccess: () => {
      addNotification({ severity: 'success', title: 'Contact linked successfully' });
      onClose();
    },
    onError: () => {
      addNotification({ severity: 'error', title: 'Failed to link contact' });
    },
  });

  const { mutateAsync: createIndividual, isPending: isCreatingIndividual } = useCreateIndividual();

  const handleSearchChange = useCallback((searchFilters: GetApplicableEntitySchemaType) => {
    setFilters(searchFilters);
  }, []);

  const { data: individualDuplicateData } = useGetDuplicateIndividuals(
    {
      firstName: debouncedFilters.firstName ?? undefined,
      lastName: debouncedFilters.lastName ?? undefined,
      phone: debouncedFilters.phone ?? undefined,
      email: debouncedFilters.email ?? undefined,
    },
    {
      enabled: !!debouncedFilters.firstName && !!debouncedFilters.lastName,
      throwOnError: false,
    }
  );

  const hasPossibleDuplicates = useMemo(
    () => individualDuplicateData && individualDuplicateData.length > 0,
    [individualDuplicateData]
  );

  const isCreateDisabled = useMemo(
    () => !defaultSearchValues?.firstName || !defaultSearchValues?.lastName,
    [defaultSearchValues?.firstName, defaultSearchValues?.lastName]
  );

  const errorText = useMemo(() => {
    const missingFields = [
      !defaultSearchValues?.firstName && 'first name',
      !defaultSearchValues?.lastName && 'last name',
    ].filter(Boolean);

    if (missingFields.length > 0) {
      const message = missingFields.join(', ');
      return `${message.charAt(0).toUpperCase()}${message.slice(1)} required. Please edit the individual and try again.`;
    }

    if (hasPossibleDuplicates) {
      return 'Duplicate individual record found.';
    }

    return undefined;
  }, [defaultSearchValues?.firstName, defaultSearchValues?.lastName, hasPossibleDuplicates]);

  const handleLinkExisting = useCallback(
    (contact: App.Data.ApplicableEntityData) => {
      updatePerson({
        application,
        person: personId,
        data: { individualId: contact.id },
      });
    },
    [updatePerson, application, personId]
  );

  const handleCreateNew = useCallback(
    async (data: GetApplicableEntitySchemaType & { duplicatesChecked?: boolean }) => {
      try {
        const individual = await createIndividual({
          firstName: data.firstName ?? '',
          lastName: data.lastName ?? '',
          phone: data.phone ?? undefined,
          email: data.email ?? '',
          duplicatesChecked: true,
        });
        updatePerson(
          { application, person: personId, data: { individualId: individual.id } },
          {
            onSuccess: () => {
              addNotification({ severity: 'success', title: 'Contact created and linked successfully' });
              onClose();
            },
            onError: () => {
              addNotification({
                severity: 'error',
                title: 'Individual created but failed to link contact',
              });
            },
          }
        );
      } catch {
        addNotification({ severity: 'error', title: 'Failed to create individual' });
      }
    },
    [createIndividual, updatePerson, application, personId, addNotification, onClose]
  );

  const getEntityHref = useCallback(
    (contact: App.Data.ApplicableEntityData) => individualsPaths.individuals.individual.home.href(contact.id),
    []
  );

  return (
    <AddEntityDrawer
      open={open}
      title={'Link to Contact'}
      type={CrmEnumsEntityType.Individual}
      onClose={onClose}
      onSearchChange={handleSearchChange}
      onLinkExisting={handleLinkExisting}
      onCreateNew={handleCreateNew}
      isCreating={isCreatingIndividual}
      isCreateDisabled={isCreateDisabled}
      errorText={errorText}
      contacts={applicableContacts}
      isLoading={isLoading}
      fetchNextPage={fetchNextPage}
      hasNextPage={hasNextPage}
      isFetchingNextPage={isFetchingNextPage}
      isMutating={updatePersonIsPending}
      getEntityHref={getEntityHref}
      defaultValues={defaultSearchValues}
      useNewCRM={canAccessNewCRM}
    />
  );
};
