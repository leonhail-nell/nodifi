import { EnumsAbrEntityStatus, EnumsAuState } from '@nodifi/types';
import { AbnBusinessDetails, Option } from '../types';

export const LocationFilter = {
  State: 'State',
  Postcode: 'Postcode',
} as const;

export const DefaultAbnLookupFilter = {
  location: LocationFilter.State,
  postcode: '',
  state: 'All',
  status: 'All',
} as const;

export const AbnTabItem = {
  current: 'Current',
  historical: 'Historical',
} as const;

export const AbnBusinessDetailsKeyName = {
  abn: 'abn',
  acn: 'acn',
  entityName: 'entity-name',
  entityType: 'entity-type',
  abnStatus: 'abn-status',
  gstStatus: 'gst-status',
  address: 'address',
  businessName: 'business-name',
} as const;

export const AbnTabItems: Option[] = [
  { id: 0, value: AbnTabItem.current },
  { id: 1, value: AbnTabItem.historical },
];

export const AbnBusinessDetailsHistorical: AbnBusinessDetails[] = [
  { text: 'Entity Name', key: 'mainName', keyName: AbnBusinessDetailsKeyName.entityName },
  { text: 'ABN Status', key: 'entityStatus', keyName: AbnBusinessDetailsKeyName.abnStatus },
  { text: 'GST Status', key: 'goodsAndServicesTax', keyName: AbnBusinessDetailsKeyName.gstStatus },
  { text: 'Main Business Location', key: 'mainBusinessPhysicalAddress', keyName: AbnBusinessDetailsKeyName.address },
  { text: 'Business Name(s)', key: 'businessName', keyName: AbnBusinessDetailsKeyName.businessName },
];

export const AbnBusinessDetailsCurrent: AbnBusinessDetails[] = [
  { text: 'ABN', key: 'ABN', keyName: AbnBusinessDetailsKeyName.abn },
  { text: 'ACN', key: 'ASICNumber', keyName: AbnBusinessDetailsKeyName.acn },
  { text: 'Entity Name', key: 'mainName', keyName: AbnBusinessDetailsKeyName.entityName },
  { text: 'Entity Type', key: 'entityType', keyName: AbnBusinessDetailsKeyName.entityType },
  { text: 'ABN Status', key: 'entityStatus', keyName: AbnBusinessDetailsKeyName.abnStatus },
  { text: 'Goods and Services Tax', key: 'goodsAndServicesTax', keyName: AbnBusinessDetailsKeyName.gstStatus },
  { text: 'Main Business Location', key: 'mainBusinessPhysicalAddress', keyName: AbnBusinessDetailsKeyName.address },
];

export const AbnPageOptions = [25, 50, 75, 100, 125, 150, 175, 200];

export const AbnDefaultRowPage = 25;

export const LocationFilterOptions = [LocationFilter.State, LocationFilter.Postcode] as const;

export type LocationFilterOptionsType = (typeof LocationFilterOptions)[number];

export const StateFilterOptions = [
  EnumsAuState.NSW,
  EnumsAuState.VIC,
  EnumsAuState.QLD,
  EnumsAuState.WA,
  EnumsAuState.SA,
  EnumsAuState.TAS,
  EnumsAuState.ACT,
  'All',
] as const;

export type StateFilterOptionsType = (typeof StateFilterOptions)[number];

export const StatusFilterOptions = ['All', EnumsAbrEntityStatus.Active] as const;

export type StatusFilterOptionsType = (typeof StatusFilterOptions)[number];
