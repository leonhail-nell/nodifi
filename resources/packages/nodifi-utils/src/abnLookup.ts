import { AbnBusinessDetails, BusinessEntityData } from '@nodifi/types';
import { format } from 'date-fns';
import { isEmpty } from 'lodash';
import { formatAbnAcn } from './formatAbnAcn';

const AbnTabItem = {
  current: 'Current',
  historical: 'Historical',
} as const;

const AbnBusinessDetailsKeyName = {
  abn: 'abn',
  acn: 'acn',
  entityName: 'entity-name',
  entityType: 'entity-type',
  abnStatus: 'abn-status',
  gstStatus: 'gst-status',
  address: 'address',
  businessName: 'business-name',
} as const;

export const AbnBusinessDetailsCurrent: AbnBusinessDetails[] = [
  { text: 'ABN', key: 'ABN', keyName: AbnBusinessDetailsKeyName.abn },
  { text: 'ACN', key: 'ASICNumber', keyName: AbnBusinessDetailsKeyName.acn },
  { text: 'Entity Name', key: 'mainName', keyName: AbnBusinessDetailsKeyName.entityName },
  { text: 'Entity Type', key: 'entityType', keyName: AbnBusinessDetailsKeyName.entityType },
  { text: 'ABN Status', key: 'entityStatus', keyName: AbnBusinessDetailsKeyName.abnStatus },
  { text: 'Goods and Services Tax', key: 'goodsAndServicesTax', keyName: AbnBusinessDetailsKeyName.gstStatus },
  { text: 'Main Business Location', key: 'mainBusinessPhysicalAddress', keyName: AbnBusinessDetailsKeyName.address },
];

export const AbnBusinessDetailsHistorical: AbnBusinessDetails[] = [
  { text: 'Entity Name', key: 'mainName', keyName: AbnBusinessDetailsKeyName.entityName },
  { text: 'ABN Status', key: 'entityStatus', keyName: AbnBusinessDetailsKeyName.abnStatus },
  { text: 'GST Status', key: 'goodsAndServicesTax', keyName: AbnBusinessDetailsKeyName.gstStatus },
  { text: 'Main Business Location', key: 'mainBusinessPhysicalAddress', keyName: AbnBusinessDetailsKeyName.address },
  { text: 'Business Name(s)', key: 'businessName', keyName: AbnBusinessDetailsKeyName.businessName },
];

export const getAbnCurrentEntityTable = (
  businessEntity: App.Nodifi.Abr.Data.BusinessEntity,
  abnBusinessDetailsCurrent: AbnBusinessDetails[]
) => {
  return abnBusinessDetailsCurrent.map((detail) => {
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

export const getAbnHistoricalEntityTable = (
  businessEntity: App.Nodifi.Abr.Data.BusinessEntity,
  abnBusinessDetailsHistorical: AbnBusinessDetails[]
) => {
  return abnBusinessDetailsHistorical.map((detail) => {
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
  type: string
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
  type: string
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

const getEntityData = (data: BusinessEntityData, type: string) => {
  return {
    value: data.organisationName,
    startDate: isHistorical(type) ? format(data.effectiveFrom, 'dd MMM yyyy') : undefined,
    endDate: isHistorical(type) ? formatHistoricalDate(data.effectiveTo ?? undefined) : undefined,
  };
};

const getAbnStatus = (data: BusinessEntityData, type: string) => {
  return {
    value: isHistorical(type) ? data.entityStatusCode : `Active From ${format(data.effectiveFrom, 'dd MMM yyyy')}`,
    startDate: isHistorical(type) ? format(data.effectiveFrom, 'dd MMM yyyy') : undefined,
    endDate: isHistorical(type) ? formatHistoricalDate(data.effectiveTo ?? undefined) : undefined,
  };
};

const getGstStatus = (data: BusinessEntityData, type: string) => {
  return {
    value: isHistorical(type) ? 'Registered' : `Active From ${format(data.effectiveFrom, 'dd MMM yyyy')}`,
    startDate: isHistorical(type) ? format(data.effectiveFrom, 'dd MMM yyyy') : undefined,
    endDate: isHistorical(type) ? formatHistoricalDate(data.effectiveTo ?? undefined) : undefined,
  };
};

const getAddress = (data: BusinessEntityData, type: string) => {
  return {
    value: `${data.stateCode ? data.stateCode : ''} ${data.postcode ? data.postcode : ''}`,
    startDate: isHistorical(type) ? format(data.effectiveFrom, 'dd MMM yyyy') : undefined,
    endDate: isHistorical(type) ? formatHistoricalDate(data.effectiveTo ?? undefined) : undefined,
  };
};

const isHistorical = (type: string) => {
  return type === AbnTabItem.historical;
};

const formatHistoricalDate = (date?: string) => {
  return date ? format(date, 'dd MMM yyyy') : '(current)';
};
