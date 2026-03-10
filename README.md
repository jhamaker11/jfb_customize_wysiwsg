**Enhanced Jet-WYSIWYG Editor for JetFormBuilder & JetEngine**

This snippet extends the standard JetFormBuilder and JetEngine WYSIWYG fields, transforming them into a high-performance editor with advanced layout and typography controls. It is based on and extends the original solution provided in the Crocoblock Gist.

**Key Features**
* Advanced Layout: Full support for Table management, Horizontal Rules, and Special Characters.
* Typography Suite: Includes example of a typography suite available in the font-family dropdown, as well as the ability to set the default font.
*   _Note: You will need to modify the font list to your liking and the fonts available to your install._
* Permission-Based Tools: Admin-only access to HTML Source Code, Visual Characters, and Visual Blocks.
* Modern UI: Re-ordered toolbars and an enabled MenuBar for a "Word Processor" feel.

**Prerequisites**
Advanced Editor Tools (Free): This snippet sources specific TinyMCE plugins (like table and code) from the tinymce-advanced directory to bypass common loading errors found when using the restricted WordPress core TinyMCE files.

**Security Implementation**
Access Control: The code plugin is restricted to users with manage_options permissions. This prevents non-admin users from accessing raw HTML, mitigating the risk of XSS (Cross-Site Scripting) or malicious JavaScript injection.

**Recommendation**: Always pair this with a post-submit sanitization hook (such as wp_kses) to ensure the submitted HTML conforms to your site's security policy.
