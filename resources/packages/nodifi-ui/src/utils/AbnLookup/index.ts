import {
  AbnBusinessDetailsCurrent,
  AbnBusinessDetailsHistorical,
  AbnBusinessDetailsKeyName,
  AbnTabItem,
} from '@/constants';
import { BusinessEntityData, TypeOfAbnBusinessDetailsKeyName, TypeofAbnTabItem } from '@/types';
import { type TypeOfEnumsAbrEntityStatus, type TypeOfEnumsAuState } from '@/types/enums';
import { formatAbnAcn } from '@/utils';
import { format } from 'date-fns';
import { isEmpty } from 'lodash';

export * from './parseAbnNameSearchResults';

export interface ParseNameSearchResultsInterface {
  id: string;
  name: string;
  abn: string;
  type: string;
  status: TypeOfEnumsAbrEntityStatus;
  state: TypeOfEnumsAuState;
  postcode: string;
}

export const getAbnCurrentEntityTable = (businessEntity: App.Nodifi.Abr.Data.BusinessEntity) => {
  return AbnBusinessDetailsCurrent.map((detail) => {
    const entityData = businessEntity[detail.key];
    const getCurrentObject = Array.isArray(entityData) && entityData.length > 0 ? entityData.find(Boolean) : undefined;
    const filteredData = getCurrentObject
      ? getAbnDetailsCurrentValue(getCurrentObject as BusinessEntityData, detail.keyName)
      : !isEmpty(entityData)
        ? getAbnDetailsCurrentValue(entityData as BusinessEntityData, detail.keyName)
        : undefined;
    return {
      headerText: detail.text,
      data: filteredData?.value,
    };
  });
};

export const getAbnHistoricalEntityTable = (businessEntity: App.Nodifi.Abr.Data.BusinessEntity) => {
  return AbnBusinessDetailsHistorical.map((detail) => {
    const entityData = businessEntity[detail.key] as BusinessEntityData[];
    const filteredData =
      Array.isArray(entityData) && entityData.length > 0
        ? entityData.map((data: BusinessEntityData) => {
            return getAbnDetailsHistoricalValue(data, detail.keyName);
          })
        : undefined;
    return {
      headerText: detail.text,
      data: filteredData,
    };
  });
};

const getAbnDetailsCurrentValue = (
  data: BusinessEntityData,
  type: TypeOfAbnBusinessDetailsKeyName
): { value: string | null; startDate?: string; endDate?: string } | undefined => {
  switch (type) {
    case AbnBusinessDetailsKeyName.abn:
      return {
        value: data?.identifierValue ? formatAbnAcn(data.identifierValue) : '',
      };
    case AbnBusinessDetailsKeyName.acn:
      return {
        value: typeof data === 'string' ? formatAbnAcn(data) : '',
      };
    case AbnBusinessDetailsKeyName.entityName:
      return getEntityData(data, AbnTabItem.current);
    case AbnBusinessDetailsKeyName.entityType:
      return {
        value: data.entityDescription,
      };
    case AbnBusinessDetailsKeyName.abnStatus:
      return getAbnStatus(data, AbnTabItem.current);
    case AbnBusinessDetailsKeyName.gstStatus:
      return getGstStatus(data, AbnTabItem.current);
    case AbnBusinessDetailsKeyName.address:
      return getAddress(data, AbnTabItem.current);
    default:
      return undefined;
  }
};

const getAbnDetailsHistoricalValue = (
  data: BusinessEntityData,
  type: TypeOfAbnBusinessDetailsKeyName
): { value: string | null; startDate?: string; endDate?: string } | undefined => {
  switch (type) {
    case AbnBusinessDetailsKeyName.entityName:
      return getEntityData(data, AbnTabItem.historical);
    case AbnBusinessDetailsKeyName.abnStatus:
      return getAbnStatus(data, AbnTabItem.historical);
    case AbnBusinessDetailsKeyName.entityType:
      return {
        value: data.entityDescription,
      };
    case AbnBusinessDetailsKeyName.gstStatus:
      return getGstStatus(data, AbnTabItem.historical);
    case AbnBusinessDetailsKeyName.address:
      return getAddress(data, AbnTabItem.historical);
    case AbnBusinessDetailsKeyName.businessName:
      return getEntityData(data, AbnTabItem.historical);
    default:
      return undefined;
  }
};

const getEntityData = (data: BusinessEntityData, type: TypeofAbnTabItem) => {
  return {
    value: data.organisationName,
    startDate: isHistorical(type) ? format(data.effectiveFrom, 'dd MMM yyyy') : undefined,
    endDate: isHistorical(type) ? formatHistoricalDate(data.effectiveTo ?? undefined) : undefined,
  };
};

const getAbnStatus = (data: BusinessEntityData, type: TypeofAbnTabItem) => {
  return {
    value: isHistorical(type) ? data.entityStatusCode : `Active From ${format(data.effectiveFrom, 'dd MMM yyyy')}`,
    startDate: isHistorical(type) ? format(data.effectiveFrom, 'dd MMM yyyy') : undefined,
    endDate: isHistorical(type) ? formatHistoricalDate(data.effectiveTo ?? undefined) : undefined,
  };
};

const getGstStatus = (data: BusinessEntityData, type: TypeofAbnTabItem) => {
  return {
    value: isHistorical(type) ? 'Registered' : `Active From ${format(data.effectiveFrom, 'dd MMM yyyy')}`,
    startDate: isHistorical(type) ? format(data.effectiveFrom, 'dd MMM yyyy') : undefined,
    endDate: isHistorical(type) ? formatHistoricalDate(data.effectiveTo ?? undefined) : undefined,
  };
};

const getAddress = (data: BusinessEntityData, type: TypeofAbnTabItem) => {
  return {
    value: `${data.stateCode ? data.stateCode : ''} ${data.postcode ? data.postcode : ''}`,
    startDate: isHistorical(type) ? format(data.effectiveFrom, 'dd MMM yyyy') : undefined,
    endDate: isHistorical(type) ? formatHistoricalDate(data.effectiveTo ?? undefined) : undefined,
  };
};

const isHistorical = (type: TypeofAbnTabItem) => {
  return type === AbnTabItem.historical;
};

const formatHistoricalDate = (date?: string) => {
  return date ? format(date, 'dd MMM yyyy') : '(current)';
};
