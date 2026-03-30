import { t } from '@nodifi/i18n';
import { organisations as organisationPaths } from '@nodifi/paths/shared/organisations.paths';
import { CrmEnumsEntityType, NodifiEnumKindsPart } from '@nodifi/types';
import { isAxiosError } from 'axios';
import { useCallback, useMemo, useState } from 'react';
import {
  useAddBusinessApplicantToEntityStructure,
  useAddBusinessGuarantorToEntityStructure,
  useAddBusinessSpvToEntityStructure,
  useAddBusinessToEntityStructure,
  useDebounce,
  useGetAvailableOrganisations,
  useGetDuplicateOrganisations,
} from '../../hooks';
import { useNotifications } from '../../providers';
import { GetApplicableEntitySchemaType } from '../../schemas/GetApplicableEntity.schema';
import { EntityStructurePartKind, ValidationErrorResponse } from '../../types';
import { AddEntityDrawer } from '../Organisations/AddEntityDrawer.component';

type AddBusinessToEntityStructureDrawerContainerProps = {
  open: boolean;
  onClose: () => void;
  application: string;
  onSuccess: () => void;
  parentPartId?: string;
  partKindId: EntityStructurePartKind;
  canAccessCrm?: boolean;
};

export const AddBusinessToEntityStructureDrawerContainer = ({
  open,
  onClose,
  application,
  onSuccess,
  parentPartId,
  partKindId,
  canAccessCrm = false,
}: AddBusinessToEntityStructureDrawerContainerProps) => {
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

  const { data: organisations, isPending: isLoading } = useGetAvailableOrganisations(
    application,
    searchParams,
    !parentPartId,
    open
  );

  const { mutate: addBusinessToEntity, isPending: addBusinessToEntityPending } = useAddBusinessToEntityStructure();
  const { mutate: addBusinessApplicant, isPending: addBusinessApplicantPending } =
    useAddBusinessApplicantToEntityStructure();
  const { mutate: addBusinessSpv, isPending: addBusinessSpvPending } = useAddBusinessSpvToEntityStructure();
  const { mutate: addBusinessGuarantor, isPending: addBusinessGuarantorPending } =
    useAddBusinessGuarantorToEntityStructure();

  const onError = useCallback(
    (error: unknown) => {
      if (isAxiosError<ValidationErrorResponse>(error) && error.response?.data?.message) {
        addNotification({ severity: 'error', title: error.response.data.message });
        return;
      }
      addNotification({ severity: 'error', title: 'Failed to add business to entity structure.' });
    },
    [addNotification]
  );

  const isMutating = useMemo(
    () =>
      addBusinessToEntityPending || addBusinessApplicantPending || addBusinessSpvPending || addBusinessGuarantorPending,
    [addBusinessApplicantPending, addBusinessGuarantorPending, addBusinessSpvPending, addBusinessToEntityPending]
  );

  const { data: organisationDuplicateData } = useGetDuplicateOrganisations(
    {
      legalName: debouncedFilters.entityName ?? undefined,
      abn: debouncedFilters.abn ?? undefined,
      acn: debouncedFilters.acn ?? undefined,
    },
    {
      enabled: !!debouncedFilters.entityName && canAccessCrm,
    }
  );

  const hasHardDuplicates = useMemo(
    () =>
      organisationDuplicateData &&
      organisationDuplicateData.length > 0 &&
      organisationDuplicateData.some((v) => v.isStrict),
    [organisationDuplicateData]
  );

  const hasSoftDuplicates = useMemo(
    () => organisationDuplicateData && organisationDuplicateData.length > 0 && !hasHardDuplicates,
    [organisationDuplicateData, hasHardDuplicates]
  );

  const errorText = useMemo(() => {
    if (hasHardDuplicates) {
      return 'Duplicate organisation record found. Unable to add contact.';
    }
    if (hasSoftDuplicates) {
      return 'Duplicate organisation record found.';
    }
    return undefined;
  }, [hasHardDuplicates, hasSoftDuplicates]);

  const handleSearchChange = useCallback((searchFilters: GetApplicableEntitySchemaType) => {
    setFilters(searchFilters);
  }, []);

  const titleAndAction = useMemo(() => `Add ${t(partKindId, { ns: 'kinds' })}`, [partKindId]);

  const getEntityHref = useCallback(
    (contact: App.Data.ApplicableEntityData) =>
      canAccessCrm && contact.linkedCrmId
        ? organisationPaths.organisations.organisation.home.href(contact.linkedCrmId)
        : undefined,
    [canAccessCrm]
  );

  const handleLinkExisting = useCallback(
    (contact: App.Data.ApplicableEntityData) => {
      const original = organisations?.find((c) => c.id === contact.id);
      if (!original) return;

      const data = {
        organisationType: original.type,
        entityId: contact.id,
        partKindId: parentPartId ? partKindId : '',
        purpose: parentPartId ? '' : (filters.purpose ?? ''),
      };

      if (parentPartId) {
        addBusinessToEntity({ application, partId: parentPartId, data }, { onSuccess, onError });
        return;
      }

      if (partKindId === NodifiEnumKindsPart.Applicant) {
        addBusinessApplicant({ application, data }, { onSuccess, onError });
        return;
      }

      if (partKindId === NodifiEnumKindsPart.SpecialPurposeVehicle) {
        addBusinessSpv({ application, data }, { onSuccess, onError });
        return;
      }

      if (partKindId === NodifiEnumKindsPart.Guarantor) {
        addBusinessGuarantor({ application, data }, { onSuccess, onError });
        return;
      }

      throw new Error(`Unsupported part kind: ${partKindId}`);
    },
    [
      addBusinessApplicant,
      addBusinessGuarantor,
      addBusinessSpv,
      addBusinessToEntity,
      application,
      organisations,
      parentPartId,
      partKindId,
      onSuccess,
      onError,
      filters.purpose,
    ]
  );

  const handleCreateNew = useCallback(() => {
    const data = {
      entityName: filters.entityName ?? '',
      entityType: filters.entityType ?? '',
      trustType: filters.trustType ?? undefined,
      abn: filters.abn ?? '',
      acn: filters.acn ?? '',
      partKindId: parentPartId ? partKindId : '',
      purpose: parentPartId ? '' : (filters.purpose ?? ''),
    };

    if (parentPartId) {
      addBusinessToEntity({ application, partId: parentPartId, data }, { onSuccess, onError });
      return;
    }

    if (partKindId === NodifiEnumKindsPart.Applicant) {
      addBusinessApplicant({ application, data }, { onSuccess, onError });
      return;
    }

    if (partKindId === NodifiEnumKindsPart.SpecialPurposeVehicle) {
      addBusinessSpv({ application, data }, { onSuccess, onError });
      return;
    }

    if (partKindId === NodifiEnumKindsPart.Guarantor) {
      addBusinessGuarantor({ application, data }, { onSuccess, onError });
      return;
    }

    throw new Error(`Unsupported part kind: ${partKindId}`);
  }, [
    addBusinessApplicant,
    addBusinessGuarantor,
    addBusinessSpv,
    addBusinessToEntity,
    application,
    filters.abn,
    filters.acn,
    filters.entityName,
    filters.entityType,
    filters.trustType,
    filters.purpose,
    parentPartId,
    partKindId,
    onSuccess,
    onError,
  ]);

  return (
    <AddEntityDrawer
      open={open}
      title={titleAndAction}
      actionLabel={titleAndAction}
      type={CrmEnumsEntityType.Organisation}
      onClose={onClose}
      onSearchChange={handleSearchChange}
      onLinkExisting={handleLinkExisting}
      onCreateNew={handleCreateNew}
      contacts={organisations || []}
      getEntityHref={getEntityHref}
      isLoading={isLoading}
      isMutating={isMutating}
      hasHardDuplicates={hasHardDuplicates}
      errorText={errorText}
      displayWatchState
      partKind={partKindId}
      useNewCRM={canAccessCrm}
    />
  );
};
