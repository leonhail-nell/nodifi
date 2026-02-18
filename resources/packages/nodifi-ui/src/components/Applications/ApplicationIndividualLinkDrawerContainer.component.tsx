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
import { AddEntityDrawer, AddEntityDrawerContact } from '../Organisations/AddEntityDrawer.component';

type ApplicationIndividualLinkDrawerContainerProps = {
  open: boolean;
  onClose: () => void;
  application: string;
  personId: string;
  defaultSearchValues?: Partial<GetApplicableEntitySchemaType>;
};

export const ApplicationIndividualLinkDrawerContainer = ({
  open,
  onClose,
  application,
  personId,
  defaultSearchValues,
}: ApplicationIndividualLinkDrawerContainerProps) => {
  const { addNotification } = useNotifications();
  const [filters, setFilters] = useState<GetApplicableEntitySchemaType>({});

  const {
    items: applicableContacts,
    isPending: isLoading,
    fetchNextPage,
    hasNextPage,
    isFetchingNextPage,
  } = useGetApplicableApplicationFormIndividualsInfinite(
    application,
    personId,
    { abn: filters.abn, acn: filters.acn, entityName: filters.entityName, entityType: filters.entityType },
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

  const debouncedFirstName = useDebounce(filters.firstName, 800);
  const debouncedLastName = useDebounce(filters.lastName, 800);
  const debouncedPhone = useDebounce(filters.phone, 800);
  const debouncedEmail = useDebounce(filters.email, 800);

  const { data: individualDuplicateData } = useGetDuplicateIndividuals({
    firstName: debouncedFirstName ?? undefined,
    lastName: debouncedLastName ?? undefined,
    phone: debouncedPhone ?? undefined,
    email: debouncedEmail ?? undefined,
  });

  const hasPossibleDuplicates = useMemo(
    () => individualDuplicateData && individualDuplicateData.length > 0,
    [individualDuplicateData]
  );

  // TODO: Update to use contact
  const handleLinkExisting = useCallback(() => {
    updatePerson({
      application,
      person: personId,
      // data: { individual_id: contact.id },
    });
  }, [updatePerson, application, personId]);

  const handleCreateNew = useCallback(
    async (data: GetApplicableEntitySchemaType & { duplicatesChecked?: boolean }) => {
      try {
        const individual = await createIndividual({
          firstName: data.firstName ?? '',
          lastName: data.lastName ?? '',
          phone: data.phone ?? undefined,
          email: data.email ?? '',
          duplicatesChecked: data.duplicatesChecked ?? false,
        });
        updatePerson(
          { application, person: personId, data: { individual_id: individual.id } as never },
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
    (contact: AddEntityDrawerContact) => individualsPaths.individuals.individual.home.href(contact.id),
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
      hasSoftDuplicates={hasPossibleDuplicates}
      duplicateErrorText={'Duplicate individual record found.'}
      contacts={applicableContacts}
      isLoading={isLoading}
      fetchNextPage={fetchNextPage}
      hasNextPage={hasNextPage}
      isFetchingNextPage={isFetchingNextPage}
      isMutating={updatePersonIsPending}
      getEntityHref={getEntityHref}
      defaultValues={defaultSearchValues}
    />
  );
};
