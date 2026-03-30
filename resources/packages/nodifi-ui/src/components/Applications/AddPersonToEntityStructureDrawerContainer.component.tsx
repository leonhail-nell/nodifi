import { t } from '@nodifi/i18n';
import { individuals as individualPaths } from '@nodifi/paths/shared/individuals.paths';
import { CrmEnumsEntityType, NodifiEnumKindsPart } from '@nodifi/types';
import { isAxiosError } from 'axios';
import { useCallback, useMemo, useState } from 'react';
import {
  useAddPersonApplicantToEntityStructure,
  useAddPersonGuarantorToEntityStructure,
  useAddPersonSpvToEntityStructure,
  useAddPersonToEntityStructure,
  useDebounce,
  useGetAvailableContacts,
  useGetDuplicateIndividuals,
} from '../../hooks';
import { useNotifications } from '../../providers';
import { GetApplicableEntitySchemaType } from '../../schemas/GetApplicableEntity.schema';
import { EntityStructurePartKind, ValidationErrorResponse } from '../../types';
import { AddEntityDrawer } from '../Organisations/AddEntityDrawer.component';

type AddPersonToEntityStructureDrawerContainerProps = {
  open: boolean;
  onClose: () => void;
  application: string;
  onSuccess: () => void;
  parentPartId?: string;
  partKindId: EntityStructurePartKind;
  canAccessCrm?: boolean;
};

export const AddPersonToEntityStructureDrawerContainer = ({
  open,
  onClose,
  application,
  onSuccess,
  parentPartId,
  partKindId,
  canAccessCrm = false,
}: AddPersonToEntityStructureDrawerContainerProps) => {
  const { addNotification } = useNotifications();
  const [filters, setFilters] = useState<GetApplicableEntitySchemaType>({});
  const debouncedFilters = useDebounce(filters, 400);

  const searchParams = useMemo(() => {
    return {
      ...debouncedFilters,
      parentPartId: parentPartId,
      partKindId: parentPartId ? partKindId : '',
    };
  }, [debouncedFilters, parentPartId, partKindId]);

  const { data: contacts, isPending: isLoading } = useGetAvailableContacts(
    application,
    searchParams,
    !parentPartId,
    open
  );

  const { mutate: addPersonToEntity, isPending: addPersonToEntityPending } = useAddPersonToEntityStructure();
  const { mutate: addPersonApplicant, isPending: addPersonApplicantPending } = useAddPersonApplicantToEntityStructure();
  const { mutate: addPersonSpv, isPending: addPersonSpvPending } = useAddPersonSpvToEntityStructure();
  const { mutate: addPersonGuarantor, isPending: addPersonGuarantorPending } = useAddPersonGuarantorToEntityStructure();

  const onError = useCallback(
    (error: unknown) => {
      if (isAxiosError<ValidationErrorResponse>(error) && error.response?.data?.message) {
        addNotification({ severity: 'error', title: error.response.data.message });
        return;
      }
      addNotification({ severity: 'error', title: 'Failed to add person to entity structure.' });
    },
    [addNotification]
  );

  const isMutating = useMemo(
    () => addPersonToEntityPending || addPersonApplicantPending || addPersonSpvPending || addPersonGuarantorPending,
    [addPersonApplicantPending, addPersonGuarantorPending, addPersonSpvPending, addPersonToEntityPending]
  );

  const { data: individualDuplicateData } = useGetDuplicateIndividuals(
    {
      firstName: debouncedFilters.firstName ?? undefined,
      lastName: debouncedFilters.lastName ?? undefined,
      phone: debouncedFilters.phone ?? undefined,
      email: debouncedFilters.email ?? undefined,
    },
    {
      enabled: !!debouncedFilters.firstName && !!debouncedFilters.lastName && canAccessCrm,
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

  const titleAndAction = useMemo(() => `Add ${t(partKindId, { ns: 'kinds' })}`, [partKindId]);

  const getEntityHref = useCallback(
    (contact: App.Data.ApplicableEntityData) =>
      canAccessCrm && contact.linkedCrmId
        ? individualPaths.individuals.individual.home.href(contact.linkedCrmId)
        : undefined,
    [canAccessCrm]
  );

  const handleLinkExisting = useCallback(
    (contact: App.Data.ApplicableEntityData) => {
      const original = contacts?.find((c) => c.id === contact.id);
      if (!original) return;

      const data = {
        applicableEntityType: original.type,
        entityId: contact.id,
        partKindId: parentPartId ? partKindId : '',
        purpose: parentPartId ? '' : (filters.purpose ?? ''),
      };

      if (parentPartId) {
        addPersonToEntity({ application, partId: parentPartId, data }, { onSuccess, onError });
        return;
      }

      if (partKindId === NodifiEnumKindsPart.Applicant) {
        addPersonApplicant({ application, data }, { onSuccess, onError });
        return;
      }

      if (partKindId === NodifiEnumKindsPart.SpecialPurposeVehicle) {
        addPersonSpv({ application, data }, { onSuccess, onError });
        return;
      }

      if (partKindId === NodifiEnumKindsPart.Guarantor) {
        addPersonGuarantor({ application, data }, { onSuccess, onError });
        return;
      }

      throw new Error(`Unsupported part kind: ${partKindId}`);
    },
    [
      contacts,
      parentPartId,
      partKindId,
      filters.purpose,
      addPersonApplicant,
      addPersonGuarantor,
      application,
      onSuccess,
      onError,
      addPersonToEntity,
      addPersonSpv,
    ]
  );

  const handleCreateNew = useCallback(() => {
    const data = {
      firstName: filters.firstName ?? '',
      lastName: filters.lastName ?? '',
      phone: filters.phone ?? '',
      email: filters.email ?? '',
      partKindId: parentPartId ? partKindId : '',
      purpose: parentPartId ? '' : (filters.purpose ?? ''),
    };

    if (parentPartId) {
      addPersonToEntity({ application, partId: parentPartId, data }, { onSuccess, onError });
      return;
    }

    if (partKindId === NodifiEnumKindsPart.Applicant) {
      addPersonApplicant({ application, data }, { onSuccess, onError });
      return;
    }

    if (partKindId === NodifiEnumKindsPart.SpecialPurposeVehicle) {
      addPersonSpv({ application, data }, { onSuccess, onError });
      return;
    }

    if (partKindId === NodifiEnumKindsPart.Guarantor) {
      addPersonGuarantor({ application, data }, { onSuccess, onError });
      return;
    }

    throw new Error(`Unsupported part kind: ${partKindId}`);
  }, [
    filters.firstName,
    filters.lastName,
    filters.phone,
    filters.email,
    filters.purpose,
    parentPartId,
    partKindId,
    addPersonApplicant,
    addPersonGuarantor,
    application,
    onSuccess,
    onError,
    addPersonToEntity,
    addPersonSpv,
  ]);

  return (
    <AddEntityDrawer
      open={open}
      title={titleAndAction}
      actionLabel={titleAndAction}
      type={CrmEnumsEntityType.Individual}
      onClose={onClose}
      onSearchChange={handleSearchChange}
      onLinkExisting={handleLinkExisting}
      onCreateNew={handleCreateNew}
      contacts={contacts || []}
      getEntityHref={getEntityHref}
      isLoading={isLoading}
      isMutating={isMutating}
      errorText={errorText}
      displayWatchState
      partKind={partKindId}
      useNewCRM={canAccessCrm}
    />
  );
};
