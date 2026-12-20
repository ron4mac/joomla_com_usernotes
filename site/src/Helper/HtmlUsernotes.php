<?php
/**
* @package		com_usernotes
* @copyright	Copyright (C) 2015-2026 RJCreations. All rights reserved.
* @license		GNU General Public License version 3 or later; see LICENSE.txt
* @since		1.6.3
*/
namespace RJCreations\Component\Usernotes\Site\Helper;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;
use RJCreations\Component\Usernotes\Site\Helper\M34C;

abstract class HtmlUsernotes
{
	protected static $instanceObj;

	public static function setInstance (Object $obj)
	{
		self::$instanceObj = $obj;
	}

	public static function itemStars ($item)
	{
		$p = $item->vcount ? (int)($item->vtotal/$item->vcount/5*100) : 0;
		return ' <div class="strate"><div class="strback"><div class="strating" style="width:'.$p.'%"></div></div></div>';
	}
	public static function itemLink ($item, $ratings=false)
	{
		$strate = '';
		if ($item->isParent) {
			$param = 'pid=';
		} else {
			$param = 'view=usernote&nid=';
			if ($ratings && $item->vtotal) {
				$strate = self::itemStars($item);
			}
		}
		$ttl = $item->secured ? base64_decode($item->title) : $item->title;
		$attrs = ['class'=>'act'];
		if (isset($item->lPath)) $attrs['title'] = $item->lPath;
		return HTMLHelper::link(
				self::aiUrl($param.$item->itemID),
				'<div class="itml '.($item->isParent?'foldm':'docum').($item->secured?' isecure':'').'">'.htmlspecialchars($ttl).'</div>',
			//	htmlspecialchars($ttl),
				$attrs
			) . $strate;
	}
	public static function itemBLink ($item, $ratings=false)
	{
		$strate = '';
		$iclass = 'docum';
		if ($item->isParent) {
			$iclass = 'foldm';
			$param = 'pid=';
		} else {
			$param = 'view=usernote&nid=';
			if ($ratings && $item->vtotal) {
				$strate = self::itemStars($item);
			}
		}
		$ttl = $item->secured ? base64_decode($item->title) : $item->title;
		$attrs = ['class'=>'act'];
		if (isset($item->lPath)) $attrs['title'] = $item->lPath;
	//	return '<div class="itml '.$iclass.($item->secured?' isecure':'').'"><button class="link2" data-href="'.self::aiUrl($param.$item->itemID).'">'.$ttl.'</button></div>'.$strate;
		return '<div class="itml '.$iclass.($item->secured?' isecure':'').'" data-href="'.self::aiUrl($param.$item->itemID).'"><button class="link2">'.$ttl.'</button></div>'.$strate;
	}
	public static function itemQview ($item, $ratings=false)
	{
		if ($item->isParent || $item->secured) return self::itemBLink($item, $ratings);

		$strate = '';
		if (!empty($item->cmntcnt)) {
			$strate .= self::getIcon('cmmm','cmnticn');
		}
		if ($ratings && $item->vtotal) {
			$strate .= self::itemStars($item);
		}

		$ttl = $item->secured ? base64_decode($item->title) : $item->title;
	//	return '<div class="itml docum'.($item->secured?' isecure':'').'"><button class="qview" data-href="'.self::aiUrl('view=usernote&nid='.$item->itemID).'">'.$ttl.'</button></div>'.$strate;
		return '<div class="itml docum'.($item->secured?' isecure':'').'" data-href="'.self::aiUrl('view=usernote&nid='.$item->itemID).'"><button class="qview">'.$ttl.'</button></div>'.$strate;
	}
	public static function prnActIcon ($id, $titl)
	{
		return HTMLHelper::link(
				self::aiUrl('task=printNote&nid='.$id),
				self::getIcon('pr','large-icon'),
				['title'=>$titl, 'class'=>'act act-left', 'onclick'=>'UNote.printNote(event,this);return false;']
			);
	}
	public static function cmntActIcon ($id, $titl, $has=0, $upd=false)
	{
		[$icnv, $xclass, $task] = $has ? ['cmm',' hasem','cmntDisp'] : ['cm','','cmntNote'];
		$icon = self::getIcon($icnv,'large-icon'.$xclass);
		if ($upd) return $icon;
		return HTMLHelper::link(
				self::aiUrl('task='.$task.'&nid='.$id),
				$icon,
				['title'=>$titl, 'class'=>'act act-left', 'onclick'=>'UNote.cmntNote(event,this);return false;']
			);
	}
	public static function newActIcon ($id, $titl)
	{
		return HTMLHelper::link(
				self::aiUrl('task=edit.addNote&pid='.$id),
				self::getIcon('nn'),
				['title'=>$titl, 'class'=>'act act-left']
			);
	}
	public static function edtActIcon ($id, $titl)
	{
		return HTMLHelper::link(
				self::aiUrl('task=edit.editNote&nid='.$id),
				self::getIcon('en'),
				['title'=>$titl, 'class'=>'act act-left']
			);
	}
	public static function movActIcon ($id, $titl)
	{
		return '<a href="javascript:void(0);" title="'.$titl.'" class="act act-left" onclick="UNote.moveTo(event)">'.self::getIcon('mv').'</a>';
	}
	public static function attActIcon ($id, $titl)
	{
		return '<a href="javascript:void(0);" title="'.$titl.'" class="act act-left" onclick="UNote.addAttach(event)">'.self::getIcon('aa').'</a>';
	}
	public static function ePubIcon ($id, $titl)
	{
		return '<a href="javascript:void(0);" title="'.$titl.'" class="act act-left" onclick="UNote.ePublish(event)">'.self::getIcon('epub').'</a>';
	}
	public static function delActIcon ($id, $titl)
	{
		return HTMLHelper::link(
				'javascript:UNote.deleteItem(event);',
			//	self::aiUrl('task=edit.deleteItem&iid='.$id),
				self::getIcon('dn','idang'),
				['title'=>$titl, 'class'=>'act act-right sure', 'data-suremsg'=>strtolower($titl)]
			);
	}
	public static function fNewActIcon ($id, $titl)
	{
		return HTMLHelper::link(
				'javascript:;',
				self::getIcon('nf'),
				['title'=>$titl, 'class'=>'act act-left', M34C::bs('toggle')=>'modal', M34C::bs('target')=>'#foldercr-modal']
			);
	}
	public static function fMovActIcon ($id, $titl)
	{
		return '<a href="javascript:void(0);" title="'.$titl.'" class="act act-left" onclick="UNote.fMoveTo(event)">'.self::getIcon('mv').'</a>';
	}
	public static function fEdtActIcon ($id, $titl)
	{
		return HTMLHelper::link(
				'javascript:;',
				self::getIcon('ef'),
				['title'=>$titl, 'class'=>'act act-right', M34C::bs('toggle')=>'modal', M34C::bs('target')=>'#foldered-modal']
			);
	}
	public static function fDelActIcon ($id, $titl)
	{
		return HTMLHelper::link(
			//	self::aiUrl('task=edit.deleteItem&iid='.$id),
				'javascript:UNote.deleteItem(event);',
				self::getIcon('df','idang'),
				['title'=>$titl, 'class'=>'act act-right sure', 'data-suremsg'=>strtolower($titl)]
			);
	}
	public static function toolActIcon ($id, $titl)
	{
		return '<a href="javascript:void(0);" title="'.$titl.'" class="act act-left" onclick="UNote.toolMenu(event);">'.self::getIcon('to').'</a>';
	}
	public static function toolInfoIcon ($id, $titl)
	{
		return '<a href="javascript:void(0);" title="'.$titl.'" class="act act-left" onclick="UNote.noteInfo(event);">'.self::getIcon('inf').'</a>';
	}


	public static function searchField ($pid, $val='', $ratings=false)
	{
		$fact = self::aiUrl('');
		$r = $ratings ? '<label class="fa-checkbox" title="starred items"><input class="hidbut" type="submit" name="starred" value="1" aria-label="starred items"><i class="fa fa-star-half-o"></i></label>' : '';
		return <<<EOD
<div class="search">
	<form name="sqry" action="{$fact}" method="POST" onsubmit="return UNote.performSearch(event,this)">
		<input type="hidden" name="task" value="search">
		<input type="hidden" name="pid" value="{$pid}">
		<input type="submit" name="enter" tabindex="-1" aria-hidden="true" style="position:absolute; left:-9999px; width:1px; height:1px;">
		<input type="search" name="sterm" size="40" results="0" autosave="true" placeholder="Search..." value="{$val}">{$r}
		<label class="fa-checkbox" title="recently added"><input class="hidbut" type="submit" name="recent" value="1" aria-label="recently added"><i class="fa fa-clock-o"></i></label>
	</form>
	<i class="fa fa-info-circle" onclick="UNote.helpDisplay('search')"></i>
</div>
EOD;
	}


	public static function nqMessage ($msg, $svrty)
	{
		Factory::getApplication()->enqueueMessage($msg, $svrty);
	}


	public static function form_dropdown ($name = '', $options = [], $selected = [], $extra = '')
	{
		if (!is_array($selected)) {
			$selected = [$selected];
		}
		// If no selected state was submitted we will attempt to set it automatically
		if (count($selected) === 0) {
			// If the form name appears in the $_POST array we have a winner!
			if (isset($_POST[$name])) {
				$selected = [$_POST[$name]];
			}
		}
		if ($extra != '') $extra = ' '.$extra;
		$multiple = (count($selected) > 1 && !str_contains($extra, 'multiple')) ? ' multiple="multiple"' : '';
		$form = '<select name="'.$name.'"'.$extra.$multiple.">\n";
		foreach ($options as $key => $val) {
			$key = (string) $key;
			if (is_array($val) && $val !== []) {
				$form .= '<optgroup label="'.$key.'">'."\n";
				foreach ($val as $optgroup_key => $optgroup_val) {
					$sel = (in_array($optgroup_key, $selected)) ? ' selected="selected"' : '';
					$form .= '<option value="'.$optgroup_key.'"'.$sel.'>'.$optgroup_val."</option>\n";
				}
				$form .= '</optgroup>'."\n";
			} else {
				$sel = (in_array($key, $selected)) ? ' selected="selected"' : '';
				$form .= '<option value="'.$key.'"'.$sel.'>'.$val."</option>\n";
			}
		}
		return $form . '</select>';
	}


	public static function form_button ($data = '', $content = '', $extra = '')
	{
		$defaults = ['name' => ((!is_array($data)) ? $data : ''), 'type' => 'button'];
		if (is_array($data) AND isset($data['content'])) {
			$content = $data['content'];
			unset($data['content']); // content is not an attribute
		}
		return "<button ".self::_parse_form_attributes($data, $defaults).$extra.">".$content."</button>";
	}


	public static function att_list ($atchs, $cid, $edt=false)
	{
		$html = '<span class="atchlbl">Attachments:</span>';
		foreach ($atchs as $atchr) {
			$atch = $atchr[0];
			$html .= '<div data-afile="'.rawurlencode($atch).'" class="atchlink">';
			$html .= '<a href="javascript:void(0);" class="noeffect" onclick="UNote.getAttach(event,this,true)" title="'.Text::_('COM_USERNOTES_DOWNFIL').'">'.self::getIcon('dl').'</a>';
			$html .= ' <a href="javascript:void(0);" class="noeffect" onclick="UNote.getAttach(event,this,false)" title="'.Text::_('COM_USERNOTES_VIEWFIL').'">'.$atch.'</a>';
			if ($edt) {
				$html .= ' <a href="javascript:void(0);" title="'.Text::_('COM_USERNOTES_DEL_ATT').'" class="att-left" onclick="UNote.aj_delAttach(event,'.$cid.',\''.$atch.'\')">'.self::getIcon('ax','idang').'</a>';
				$html .= ' <a href="javascript:void(0);" title="'.Text::_('COM_USERNOTES_REN_ATT').'" class="att-left" onclick="UNote.aj_renAttach(event,'.$cid.',\''.$atch.'\')">'.self::getIcon('ae','idarn').'</a>';
			}
			$html .= '</div>';
		}
		return $html;
	}


	// a simple function to get one of our system icons
	public static function getIcon ($ico, $clss='')
	{
		static $v;
		static $icos;
	
		if (!isset($v)) {
			$v = (int)JVERSION > 3 ? 1 : 0;
			$icos = [
				'nf'=>['icon-folder-plus-2','fa fa-folder-plus'],
				'ef'=>['icon-edit','fa fa-pencil-alt'],
				'df'=>['icon-folder-remove','fa fa-folder-minus'],
				'nn'=>['icon-file-plus','far fa-plus-square'],
				'en'=>['icon-edit','fa fa-edit'],
				'dn'=>['icon-file-minus','fa fa-minus'],
				'aa'=>['icon-attachment','fa fa-paperclip'],
				'ae'=>['icon-pencil-2','fa fa-pencil-alt'],
				'ax'=>['icon-remove','fa fa-times-circle'],
				'mv'=>['icon-move','fa fa-arrows-alt'],
				'to'=>['icon-wrench','fa fa-wrench'],
				'pr'=>['icon-print','fa fa-print'],
				'inf'=>['icon-info-2','fa fa-info-circle'],
				'cm'=>['icon-comment','far fa-comment'],
				'cmm'=>['icon-comments-2','fas fa-comments'],
				'cmms'=>['icon-comments-2','far fa-xs fa-comments'],
				'cmmm'=>['icon-comments-2','far fa-comments'],
				'dl'=>['icon-download','fa fa-download'],
				'xdel'=>['icon-remove','far fa-times-circle'],
				'abrt'=>['icon-times','fa fa-window-close'],
				'clip'=>['icon-attach','fa fa-xs fa-paperclip'],
				'lock'=>['icon-lock','fas fa-lock'],
				'ulck'=>['icon-unlock','fas fa-unlock'],
				'epub'=>['','fa fa-newspaper-o']
			];
		}

		$icls = $icos[$ico][$v] . ($clss?(' '.$clss):'');
		return '<i class="'.$icls.'"> </i>';
	}


/***** private functions *****/

	private static function _parse_form_attributes ($attributes, array $default): string
	{
		if (is_array($attributes)) {
			foreach ($default as $key => $val) {
				if (isset($attributes[$key])) {
					$default[$key] = $attributes[$key];
					unset($attributes[$key]);
				}
			}
			if (count($attributes) > 0) {
				$default = array_merge($default, $attributes);
			}
		}
		$att = '';
		foreach ($default as $key => $val) {
			if ($key == 'value') {
				$val = self::form_prep($val, $default['name']);
			}
			$att .= $key . '="' . $val . '" ';
		}
		return $att;
	}


	private static function aiUrl (string $prms, $xml=true)
	{
		if (is_array($prms)) $prms = http_build_query($prms);
		return Route::_('index.php?option=com_usernotes'.($prms?('&'.$prms):'').'&Itemid='.self::$instanceObj->menuid, $xml);
	}


//	private static function mnuId ()
//	{
//		static $mnuId = 0;
//
//		if (!$mnuId) {
//			$mnuId = Factory::getApplication()->input->getInt('Itemid', 0);
//		}
//		return $mnuId;
//	}


	private static function form_prep ($str = '', $field_name = '')
	{
		static $prepped_fields = [];

		// if the field name is an array we do this recursively
		if (is_array($str)) {
			foreach ($str as $key => $val) {
				$str[$key] = form_prep($val);
			}
			return $str;
		}
		if ($str === '') {
			return '';
		}

		// we've already prepped a field with this name
		// @todo need to figure out a way to namespace this so
		// that we know the *exact* field and not just one with
		// the same name
		if (isset($prepped_fields[$field_name])) {
			return $str;
		}

		$str = htmlspecialchars($str);

		// In case htmlspecialchars misses these.
		$str = str_replace(["'", '"'], ["&#39;", "&quot;"], $str);

		if ($field_name != '') {
			$prepped_fields[$field_name] = $field_name;
		}

		return $str;
	}


}