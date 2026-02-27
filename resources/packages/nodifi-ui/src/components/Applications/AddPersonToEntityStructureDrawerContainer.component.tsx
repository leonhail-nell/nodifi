import { t } from '@nodifi/i18n';
import { individuals as individualPaths } from '@nodifi/paths/shared/individuals.paths';
import { CrmEnumsEntityType, NodifiEnumKindsPart } from '@nodifi/types';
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
import { usePlatformContext } from '../../providers';
import { GetApplicableEntitySchemaType } from '../../schemas/GetApplicableEntity.schema';
import { EntityStructurePartKind } from '../../types';
import { AddEntityDrawer } from '../Organisations/AddEntityDrawer.component';

type AddPersonToEntityStructureDrawerContainerProps = {
  open: boolean;
  onClose: () => void;
  application: string;
  canAccessCrm?: boolean;
  onSuccess: () => void;
  parentPartId?: string;
  partKindId: EntityStructurePartKind;
};

export const AddPersonToEntityStructureDrawerContainer = ({
  open,
  onClose,
  application,
  canAccessCrm = false,
  onSuccess,
  parentPartId,
  partKindId,
}: AddPersonToEntityStructureDrawerContainerProps) => {
  const { isCustomerPortal } = usePlatformContext();
  const [filters, setFilters] = useState<GetApplicableEntitySchemaType>({});
  const debouncedFilters = useDebounce(filters, 400);

  const searchParams = useMemo(() => {
    return {
      ...debouncedFilters,
      parentPartId: parentPartId,
      partKindId: parentPartId ? partKindId : '',
    };
  }, [debouncedFilters, parentPartId, partKindId]);

  const { data: contacts, isPending: isLoading } = useGetAvailableContacts(application, searchParams, open);

  const { mutate: addPersonToEntity, isPending: addPersonToEntityPending } = useAddPersonToEntityStructure();
  const { mutate: addPersonApplicant, isPending: addPersonApplicantPending } = useAddPersonApplicantToEntityStructure();
  const { mutate: addPersonSpv, isPending: addPersonSpvPending } = useAddPersonSpvToEntityStructure();
  const { mutate: addPersonGuarantor, isPending: addPersonGuarantorPending } = useAddPersonGuarantorToEntityStructure();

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

  const title = useMemo(() => `Add ${t(partKindId, { ns: 'kinds' })}`, [partKindId]);
  const actionLabel = useMemo(() => `Create ${t(partKindId, { ns: 'kinds' })}`, [partKindId]);

  const getEntityHref = useCallback(
    (contact: App.Data.ApplicableEntityData) =>
      canAccessCrm && !isCustomerPortal && contact.linkedCrmId
        ? individualPaths.individuals.individual.home.href(contact.linkedCrmId)
        : undefined,
    [canAccessCrm, isCustomerPortal]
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
        addPersonToEntity({ application, partId: parentPartId, data }, { onSuccess });
        return;
      }

      if (partKindId === NodifiEnumKindsPart.Applicant) {
        addPersonApplicant({ application, data }, { onSuccess });
        return;
      }

      if (partKindId === NodifiEnumKindsPart.SpecialPurposeVehicle) {
        addPersonSpv({ application, data }, { onSuccess });
        return;
      }

      if (partKindId === NodifiEnumKindsPart.Guarantor) {
        addPersonGuarantor({ application, data }, { onSuccess });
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
      addPersonToEntity({ application, partId: parentPartId, data }, { onSuccess });
      return;
    }

    if (partKindId === NodifiEnumKindsPart.Applicant) {
      addPersonApplicant({ application, data }, { onSuccess });
      return;
    }

    if (partKindId === NodifiEnumKindsPart.SpecialPurposeVehicle) {
      addPersonSpv({ application, data }, { onSuccess });
      return;
    }

    if (partKindId === NodifiEnumKindsPart.Guarantor) {
      addPersonGuarantor({ application, data }, { onSuccess });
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
    addPersonToEntity,
    addPersonSpv,
  ]);

  return (
    <AddEntityDrawer
      open={open}
      title={title}
      actionLabel={actionLabel}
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
    />
  );
};
