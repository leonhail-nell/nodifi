import { individuals as individualPaths } from '@nodifi/paths/shared/individuals.paths';
import { CrmEnumsEntityType, EnumsApplicableEntityType, NodifiEnumKindsPart } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { useAddPersonConsumer, useDebounce, useGetAvailableContacts, useGetDuplicateIndividuals } from '../../hooks';
import { usePlatformContext } from '../../providers';
import { AddPersonConsumerDrawerSchemaType } from '../../schemas';
import { GetApplicableEntitySchemaType } from '../../schemas/GetApplicableEntity.schema';
import { IndividualPartKind } from '../../types';
import { AddEntityDrawer } from '../Organisations/AddEntityDrawer.component';

type AddPersonConsumerDrawerContainerProps = {
  open: boolean;
  onClose: () => void;
  application: string;
  canAccessCrm?: boolean;
  onSuccess: (person: App.ApplicationForms.Data.Responses.PersonData) => void;
};

export const AddPersonConsumerDrawerContainer = ({
  open,
  onClose,
  application,
  canAccessCrm = false,
  onSuccess,
}: AddPersonConsumerDrawerContainerProps) => {
  const { isCustomerPortal } = usePlatformContext();
  const [filters, setFilters] = useState<GetApplicableEntitySchemaType>({});
  const debouncedFilters = useDebounce(filters, 400);

  const { data: contacts, isPending: isLoading } = useGetAvailableContacts(application, debouncedFilters, open);
  const { mutate: addPerson, isPending: isMutating } = useAddPersonConsumer();
  const { data: individualDuplicateData } = useGetDuplicateIndividuals(
    {
      firstName: debouncedFilters.firstName ?? undefined,
      lastName: debouncedFilters.lastName ?? undefined,
      phone: debouncedFilters.phone ?? undefined,
      email: debouncedFilters.email ?? undefined,
    },
    {
      enabled: !!debouncedFilters.firstName && !!debouncedFilters.lastName && canAccessCrm && !isCustomerPortal,
    }
  );

  const hasPossibleDuplicates = useMemo(
    () => individualDuplicateData && individualDuplicateData.length > 0,
    [individualDuplicateData]
  );

  const errorText = useMemo(() => {
    if (hasPossibleDuplicates) {
      return 'Duplicate individual record found.';
    }
    return undefined;
  }, [hasPossibleDuplicates]);

  const handleSearchChange = useCallback((searchFilters: GetApplicableEntitySchemaType) => {
    setFilters(searchFilters);
  }, []);

  const getEntityHref = useCallback(
    (contact: App.Data.ApplicableEntityData) =>
      canAccessCrm && !isCustomerPortal && contact.linkedCrmId
        ? individualPaths.individuals.individual.home.href(contact.linkedCrmId)
        : undefined,
    [canAccessCrm, isCustomerPortal]
  );

  const individualPartKind = useMemo<IndividualPartKind>(
    () =>
      filters.partKind === NodifiEnumKindsPart.Applicant || filters.partKind === NodifiEnumKindsPart.NonBorrowingSpouse
        ? filters.partKind
        : NodifiEnumKindsPart.Applicant,
    [filters.partKind]
  );

  const handleCreateExisting = useCallback(
    (contact: App.Data.ApplicableEntityData) => {
      const original = contacts?.find((c) => c.id === contact.id);
      if (!original) return;

      const data: Extract<AddPersonConsumerDrawerSchemaType, { selectExisting: true }> = {
        selectExisting: true,
        partKind: individualPartKind,
        existingIndividual: original.type === EnumsApplicableEntityType.Individual ? contact.id : undefined,
        existingContact: original.type === EnumsApplicableEntityType.Person ? contact.id : undefined,
      };

      addPerson({ application, data }, { onSuccess: onSuccess });
    },
    [addPerson, application, contacts, individualPartKind, onSuccess]
  );

  const handleCreateNew = useCallback(() => {
    const data: Extract<AddPersonConsumerDrawerSchemaType, { selectExisting: false }> = {
      selectExisting: false,
      partKind: individualPartKind,
      personalDetails: {
        firstName: filters.firstName ?? '',
        middleName: '',
        lastName: filters.lastName ?? '',
        phone: filters.phone ?? '',
        email: filters.email ?? '',
      },
      duplicateChecked: !!hasPossibleDuplicates,
    };

    addPerson({ application, data }, { onSuccess: onSuccess });
  }, [
    addPerson,
    application,
    filters.email,
    filters.firstName,
    individualPartKind,
    filters.lastName,
    filters.phone,
    hasPossibleDuplicates,
    onSuccess,
  ]);

  return (
    <AddEntityDrawer
      open={open}
      title={'Add Person'}
      actionLabel={'Create Person'}
      type={CrmEnumsEntityType.Individual}
      onClose={onClose}
      onSearchChange={handleSearchChange}
      onLinkExisting={handleCreateExisting}
      onCreateNew={handleCreateNew}
      contacts={contacts || []}
      getEntityHref={getEntityHref}
      isLoading={isLoading}
      isMutating={isMutating}
      errorText={errorText}
      displayWatchState
      partKind={individualPartKind}
    />
  );
};
